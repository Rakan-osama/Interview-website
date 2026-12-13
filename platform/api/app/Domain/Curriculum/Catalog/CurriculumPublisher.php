<?php

namespace App\Domain\Curriculum\Catalog;

use App\Domain\Curriculum\FocusedDesign;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

final class CurriculumPublisher
{
    public function __construct(
        private readonly CurriculumCatalog $catalog,
        private readonly CurriculumValidator $validator,
        private readonly LessonContentCompiler $compiler,
    ) {}

    public function publish(bool $dryRun = false): array
    {
        $lessons = $this->catalog->lessons();
        $this->validator->validate($lessons);
        $changes = $this->changes($lessons);
        if ($dryRun || ($changes['changed'] === 0 && $changes['changedTracks'] === 0 && $changes['retired'] === 0)) {
            return $changes;
        }

        DB::transaction(function () use ($lessons, $changes): void {
            $trackIds = $this->publishTracks($this->catalog->tracks());
            foreach ($lessons as $definition) {
                $this->publishLesson($definition, $trackIds[$definition->trackLegacyKey]);
            }
            $this->retireLessons($changes['retiredKeys']);
        });

        return $changes;
    }

    private function retireLessons(array $keys): void
    {
        $map = FocusedDesign::retirements();
        $successors = DB::table('lessons')->whereIn('legacy_key', array_values(FocusedDesign::MERGED))
            ->whereNull('retired_at')->pluck('id', 'legacy_key');
        foreach ($keys as $key) {
            $target = $map[$key];
            if ($target !== null && ! isset($successors[$target])) {
                throw new RuntimeException("Missing active successor {$target} for {$key}.");
            }
            DB::table('lessons')->where('legacy_key', $key)->whereNull('retired_at')->update([
                'retired_at' => now(), 'superseded_by_lesson_id' => $target ? $successors[$target] : null,
                'retirement_reason' => $target ? 'Merged into the canonical lesson.' : 'Archived when the track was consolidated.',
                'updated_at' => now(),
            ]);
        }
    }

    /** @param LessonDefinition[] $lessons */
    private function changes(array $lessons): array
    {
        $changed = [];
        $created = [];
        $changedTracks = 0;
        $existingTrackIds = [];
        $categoryIds = DB::table('categories')->pluck('id', 'slug');
        foreach ($this->catalog->tracks() as $definition) {
            $track = $definition['track'];
            $existing = DB::table('tracks')->where('legacy_key', $track['legacyKey'])->first();
            $existingTrackIds[$track['legacyKey']] = $existing?->id;
            if (! $existing || ! $this->trackMatches($existing, $track, $categoryIds[$track['categorySlug']] ?? null)) {
                $changedTracks++;
            }
        }
        foreach ($lessons as $definition) {
            $existing = DB::table('lessons')->where('legacy_key', $definition->legacyKey)->first();
            if (! $existing) {
                $created[] = $definition->legacyKey;
                continue;
            }
            $compiled = $this->compiler->compile($definition);
            if ($existing->retired_at !== null || $existing->track_id !== $existingTrackIds[$definition->trackLegacyKey]
                || $this->lessonDiffers($existing, $compiled['fields'])
                || $this->criteriaDiffer($existing->id, $compiled['criteria'])
                || $this->sourcesDiffer($existing->id, $compiled['sourceKeys'])) {
                $changed[] = $definition->legacyKey;
            }
        }

        $retired = DB::table('lessons')->whereNull('retired_at')->whereIn('legacy_key', array_keys(FocusedDesign::retirements()))
            ->orderBy('legacy_key')->pluck('legacy_key')->all();

        return [
            'catalogLessons' => count($lessons),
            'created' => count($created),
            'changed' => count($changed) + count($created),
            'unchanged' => count($lessons) - count($changed) - count($created),
            'changedTracks' => $changedTracks,
            'createdKeys' => $created,
            'changedKeys' => $changed,
            'retired' => count($retired),
            'retiredKeys' => $retired,
        ];
    }

    private function publishTracks(array $tracks): array
    {
        $ids = [];
        foreach ($tracks as $definition) {
            $track = $definition['track'];
            $existing = DB::table('tracks')->where('legacy_key', $track['legacyKey'])->first();
            $categoryId = DB::table('categories')->where('slug', $track['categorySlug'])->value('id');
            if (! $categoryId) {
                throw new RuntimeException("Missing category {$track['categorySlug']} for track {$track['legacyKey']}.");
            }
            $id = $existing?->id ?? (string) Str::ulid();
            DB::table('tracks')->updateOrInsert(['legacy_key' => $track['legacyKey']], [
                'id' => $id,
                'category_id' => $categoryId,
                'slug' => $track['slug'],
                'title' => $track['title'],
                'title_ar' => null,
                'description' => $track['description'],
                'color' => $track['color'],
                'icon' => $track['icon'],
                'position' => $track['position'],
                'created_at' => $existing?->created_at ?? now(),
                'updated_at' => $existing && $this->trackMatches($existing, $track, $categoryId) ? $existing->updated_at : now(),
            ]);
            $ids[$track['legacyKey']] = $id;
        }

        return $ids;
    }

    private function publishLesson(LessonDefinition $definition, string $trackId): void
    {
        $compiled = $this->compiler->compile($definition);
        $fields = $compiled['fields'];
        $existing = DB::table('lessons')->where('legacy_key', $definition->legacyKey)->lockForUpdate()->first();
        $criteriaChanged = ! $existing || $this->criteriaDiffer($existing->id, $compiled['criteria']);
        $sourcesChanged = ! $existing || $this->sourcesDiffer($existing->id, $compiled['sourceKeys']);
        $changed = ! $existing || $existing->retired_at !== null || $this->lessonDiffers($existing, $fields) || $existing->track_id !== $trackId || $criteriaChanged || $sourcesChanged;
        $id = $existing?->id ?? (string) Str::ulid();
        if ($existing && $changed) {
            DB::table('content_revisions')->insert([
                'id' => (string) Str::ulid(),
                'actor_id' => null,
                'resource_type' => 'lesson',
                'resource_id' => $id,
                'version' => (int) $existing->version,
                'snapshot' => json_encode((array) $existing, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        if ($changed) {
            DB::table('lessons')->updateOrInsert(['legacy_key' => $definition->legacyKey], [
                'id' => $id,
                'track_id' => $trackId,
                ...$this->databaseFields($fields),
                'version' => $existing ? (int) $existing->version + 1 : 1,
                'retired_at' => null,
                'superseded_by_lesson_id' => null,
                'retirement_reason' => null,
                'created_at' => $existing?->created_at ?? now(),
                'updated_at' => now(),
            ]);
        }

        if ($criteriaChanged) {
            $this->publishCriteria($id, $compiled['criteria']);
        }
        if ($sourcesChanged) {
            $this->publishSources($id, $compiled['sourceKeys']);
        }
    }

    private function publishCriteria(string $lessonId, array $criteria): void
    {
        foreach ($criteria as $position => $criterion) {
            $existing = DB::table('rubric_criteria')->where('lesson_id', $lessonId)->where('position', $position)->first();
            DB::table('rubric_criteria')->updateOrInsert(
                ['lesson_id' => $lessonId, 'position' => $position],
                [
                    'id' => $existing?->id ?? (string) Str::ulid(),
                    'label' => $criterion['label'],
                    'description' => $criterion['description'],
                    'terms' => json_encode(array_values($criterion['terms']), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    'evidence_groups' => json_encode(array_values($criterion['evidenceGroups']), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    'weight' => $criterion['weight'],
                    'created_at' => $existing?->created_at ?? now(),
                    'updated_at' => now(),
                ],
            );
        }
        DB::table('rubric_criteria')->where('lesson_id', $lessonId)->where('position', '>=', count($criteria))->delete();
    }

    private function publishSources(string $lessonId, array $sourceKeys): void
    {
        $sources = DB::table('content_sources')->whereIn('source_key', $sourceKeys)->pluck('id', 'source_key');
        if ($sources->count() !== count($sourceKeys)) {
            $registry = config('curriculum_sources.sources', []);
            foreach (array_diff($sourceKeys, $sources->keys()->all()) as $key) {
                $source = $registry[$key] ?? throw new RuntimeException("Unknown curriculum source key: {$key}");
                DB::table('content_sources')->insertOrIgnore([
                    'id' => (string) Str::ulid(), 'source_key' => $key, 'title' => $source['title'],
                    'publisher' => $source['publisher'], 'url' => $source['url'], 'applicable_version' => $source['version'],
                    'section_locator' => $source['section'], 'reviewed_at' => config('curriculum_sources.reviewed_at'),
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
            $sources = DB::table('content_sources')->whereIn('source_key', $sourceKeys)->pluck('id', 'source_key');
            if ($sources->count() !== count($sourceKeys)) {
                throw new RuntimeException('Could not register all required curriculum sources.');
            }
        }
        DB::table('content_source_links')->where('resource_type', 'lesson')->where('resource_id', $lessonId)
            ->whereNotIn('content_source_id', $sources->values()->all())->delete();
        foreach ($sourceKeys as $position => $sourceKey) {
            DB::table('content_source_links')->updateOrInsert([
                'content_source_id' => $sources[$sourceKey],
                'resource_type' => 'lesson',
                'resource_id' => $lessonId,
            ], [
                'is_primary' => $position === 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function lessonDiffers(object $existing, array $fields): bool
    {
        foreach ($fields as $key => $value) {
            $current = $existing->{$key} ?? null;
            if ($key === 'learning_content') {
                $current = is_string($current) ? json_decode($current, true) : $current;
            }
            if ($current != $value) {
                return true;
            }
        }

        return false;
    }

    private function criteriaDiffer(string $lessonId, array $criteria): bool
    {
        $existing = DB::table('rubric_criteria')->where('lesson_id', $lessonId)->orderBy('position')->get();
        if ($existing->count() !== count($criteria)) {
            return true;
        }
        foreach ($criteria as $position => $criterion) {
            $row = $existing[$position] ?? null;
            if (! $row
                || $row->label !== $criterion['label']
                || $row->description !== $criterion['description']
                || (int) $row->weight !== (int) $criterion['weight']
                || (json_decode((string) $row->terms, true) ?: []) != array_values($criterion['terms'])
                || (json_decode((string) $row->evidence_groups, true) ?: []) != array_values($criterion['evidenceGroups'])) {
                return true;
            }
        }

        return false;
    }

    private function sourcesDiffer(string $lessonId, array $sourceKeys): bool
    {
        $existing = DB::table('content_source_links')
            ->join('content_sources', 'content_sources.id', '=', 'content_source_links.content_source_id')
            ->where('resource_type', 'lesson')->where('resource_id', $lessonId)
            ->get(['content_sources.source_key', 'content_source_links.is_primary']);
        if ($existing->count() !== count($sourceKeys)) {
            return true;
        }
        $actual = $existing->pluck('source_key')->sort()->values()->all();
        $expected = collect($sourceKeys)->sort()->values()->all();
        $primary = $existing->firstWhere('is_primary', true)?->source_key;

        return $actual !== $expected || $primary !== ($sourceKeys[0] ?? null);
    }

    private function databaseFields(array $fields): array
    {
        $fields['learning_content'] = json_encode($fields['learning_content'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        return $fields;
    }

    private function trackMatches(object $existing, array $track, ?string $categoryId): bool
    {
        if ($existing->category_id !== $categoryId) {
            return false;
        }
        foreach (['slug', 'title', 'description', 'color', 'icon', 'position'] as $field) {
            if ($existing->{$field} != $track[$field]) {
                return false;
            }
        }

        return true;
    }
}
