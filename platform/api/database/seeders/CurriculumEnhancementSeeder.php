<?php

namespace Database\Seeders;

use App\Domain\Curriculum\AuthoredConcepts;
use App\Domain\Curriculum\Catalog\CurriculumCatalog;
use App\Domain\Curriculum\ContentFingerprint;
use App\Domain\Curriculum\CurriculumMetadata;
use App\Domain\Curriculum\GuidedLesson;
use App\Domain\Curriculum\ProjectWalkthrough;
use App\Domain\Curriculum\WalletTeaching;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;

final class CurriculumEnhancementSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = app(CurriculumCatalog::class);
        if ($errors = CurriculumMetadata::validate(CurriculumMetadata::all($catalog))) {
            throw new LogicException(implode(' ', $errors));
        }
        DB::transaction(function (): void {
            $this->concepts();
            $this->guides();
            $this->projects();
            $this->resources();
            app(CompetencySeeder::class)->roles();
            $this->reviews();
        });
    }

    private function concepts(): void
    {
        foreach (AuthoredConcepts::workshops() as $slug => [$key, $workshop]) {
            $existing = DB::table('concepts')->where('slug', $slug)->first();
            if ($existing && $existing->legacy_key !== 'concept:'.$key) {
                throw new LogicException("Concept slug already owned: {$slug}");
            }
            if (! $existing) {
                DB::table('concepts')->insert([
                    'id' => (string) Str::ulid(), 'slug' => $slug, 'legacy_key' => 'concept:'.$key,
                    'title' => $workshop['title'], 'group_name' => str_starts_with($key, 'warehouse:') ? 'Data Warehousing' : 'Engineering workshops',
                    'content' => json_encode(AuthoredConcepts::content($slug), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
        foreach (DB::table('concepts')->get() as $concept) {
            $content = AuthoredConcepts::content($concept->slug);
            if (! $content) {
                if (! str_starts_with($concept->legacy_key, 'concept:delivery:')) {
                    throw new LogicException("Missing authored concept {$concept->slug}.");
                }

                continue;
            }
            $encoded = json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            if ($concept->content !== $encoded) {
                DB::table('content_revisions')->insert([
                    'id' => (string) Str::ulid(), 'actor_id' => null, 'resource_type' => 'concept', 'resource_id' => $concept->id,
                    'version' => $concept->version, 'snapshot' => json_encode((array) $concept, JSON_THROW_ON_ERROR),
                    'created_at' => now(), 'updated_at' => now(),
                ]);
                DB::table('concepts')->where('id', $concept->id)->update([
                    'content' => $encoded, 'title' => preg_replace('/\s*[—–-]\s*$/u', '', $concept->title),
                    'version' => $concept->version + 1, 'updated_at' => now(),
                ]);
            }
            $lesson = DB::table('lessons')->where('legacy_key', $content['exampleLessonKey'])->first();
            if (! $lesson) {
                throw new LogicException("Example owner is not published for {$concept->slug}.");
            }
            DB::table('concept_lesson')->where('concept_id', $concept->id)->where('lesson_id', '!=', $lesson->id)->delete();
            DB::table('concept_lesson')->updateOrInsert(['concept_id' => $concept->id, 'lesson_id' => $lesson->id]);
            $sourceIds = [];
            foreach (GuidedLesson::find($lesson->legacy_key)['sources'] as $source) {
                $sourceIds[] = $this->source($source);
            }
            DB::table('content_source_links')->where('resource_type', 'concept')->where('resource_id', $concept->id)->whereNotIn('content_source_id', $sourceIds)->delete();
            foreach (array_unique($sourceIds) as $position => $sourceId) {
                DB::table('content_source_links')->updateOrInsert(['resource_type' => 'concept', 'resource_id' => $concept->id, 'content_source_id' => $sourceId],
                    ['is_primary' => $position === 0, 'created_at' => now(), 'updated_at' => now()]);
            }
            // Old claims may have been copied from an unrelated lesson. Rebind by stable criterion.
            $criteria = DB::table('rubric_criteria')->where('lesson_id', $lesson->id)->orderBy('position')->get();
            DB::table('concept_claims')->where('concept_id', $concept->id)
                ->whereNotIn('claim_key', $criteria->map(fn ($criterion) => 'authored-'.$criterion->id)->all())->delete();
            foreach ($criteria as $criterion) {
                $key = 'authored-'.$criterion->id;
                $existing = DB::table('concept_claims')->where('concept_id', $concept->id)->where('claim_key', $key)->first();
                $id = $existing?->id ?? (string) Str::ulid();
                DB::table('concept_claims')->updateOrInsert(['concept_id' => $concept->id, 'claim_key' => $key], [
                    'id' => $id, 'statement' => $criterion->description, 'evidence_groups' => $criterion->evidence_groups ?? '[]',
                    'position' => $criterion->position, 'created_at' => $existing?->created_at ?? now(), 'updated_at' => now(),
                ]);
                DB::table('rubric_criterion_claim')->updateOrInsert(['rubric_criterion_id' => $criterion->id, 'concept_claim_id' => $id]);
                DB::table('concept_claim_source')->where('concept_claim_id', $id)->whereNotIn('content_source_id', $sourceIds)->delete();
                foreach (array_unique($sourceIds) as $sourceId) {
                    $source = DB::table('content_sources')->where('id', $sourceId)->first();
                    DB::table('concept_claim_source')->updateOrInsert(['concept_claim_id' => $id, 'content_source_id' => $sourceId],
                        ['section_locator' => $source->section_locator, 'support_note' => 'Example-owner reference for '.$criterion->label.'; editorial claim verification pending.', 'verified_at' => null]);
                }
            }
        }
    }

    private function source(array $source): string
    {
        $existing = DB::table('content_sources')->where('url', $source['url'])->first();
        if ($existing) {
            return $existing->id;
        }
        $id = (string) Str::ulid();
        DB::table('content_sources')->insert([
            'id' => $id, 'source_key' => 'authored-'.substr(hash('sha256', $source['url']), 0, 20),
            'title' => $source['title'], 'publisher' => parse_url($source['url'], PHP_URL_HOST), 'url' => $source['url'],
            'applicable_version' => 'Linked edition; check the example runtime before execution',
            'section_locator' => $source['title'], 'reviewed_at' => now()->toDateString(), 'created_at' => now(), 'updated_at' => now(),
        ]);

        return $id;
    }

    private function guides(): void
    {
        $designs = require database_path('curriculum/guide-designs.php');
        foreach (DB::table('feature_guides')->get() as $guide) {
            $design = $designs[$guide->slug] ?? throw new LogicException("Missing guide {$guide->slug}.");
            foreach (['Data model and invariants', 'API and authorization contract', 'State transitions', 'Failure exercise', 'Acceptance evidence'] as $position => $title) {
                $existing = DB::table('guide_sections')->where('feature_guide_id', $guide->id)->where('position', $position)->first();
                DB::table('guide_sections')->updateOrInsert(['feature_guide_id' => $guide->id, 'position' => $position], [
                    'id' => $existing?->id ?? (string) Str::ulid(), 'type' => ['boundaries', 'objective', 'flow', 'failures', 'verification'][$position],
                    'title' => $title, 'content' => json_encode($design[$position], JSON_THROW_ON_ERROR),
                    'created_at' => $existing?->created_at ?? now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    private function projects(): void
    {
        $designs = require database_path('curriculum/guide-designs.php');
        foreach (require database_path('curriculum/project-specs.php') as $slug => [$guide, $keys, $fixture]) {
            $project = DB::table('projects')->where('slug', $slug)->first();
            if (! $project) {
                throw new LogicException("Missing project {$slug}.");
            }
            $content = json_decode($project->content, true, flags: JSON_THROW_ON_ERROR);
            $design = $designs[$guide];
            $content['scenario'] = $fixture;
            $content['fixture'] = (require database_path('curriculum/project-fixtures.php'))[$slug];
            $content['walkthrough'] = ProjectWalkthrough::for($slug);
            $content['requirements'] = [$design[0], $design[1]];
            $content['invariants'] = [$design[0]];
            $content['acceptanceTests'] = [$design[4]];
            $content['failureInjection'] = $design[3];
            $content['milestones'] = [
                ['title' => 'Specify the fixture outcome', 'deliverable' => $design[0]],
                ['title' => 'Implement the contract', 'deliverable' => $design[1]],
                ['title' => 'Exercise competing transitions', 'deliverable' => $design[2].' '.$design[3]],
                ['title' => 'Record acceptance evidence', 'deliverable' => $design[4]],
            ];
            $content['recoveryExercise'] = $design[2].' Verify: '.$design[4];
            $content['solutionGuide']['designRationale'] = $design[0].' '.$design[2];
            $content['solutionGuide']['failureAnalysis'] = $design[3].' '.$design[4];
            $content['solutionGuide']['representativeCode'] = GuidedLesson::find($keys[0])['solution'];
            $rows = DB::table('lessons')->join('tracks', 'tracks.id', '=', 'lessons.track_id')->whereIn('lessons.legacy_key', $keys)
                ->get(['lessons.id', 'lessons.slug', 'lessons.title', 'lessons.legacy_key', 'tracks.slug as trackSlug'])->keyBy('legacy_key');
            $content['linkedLessons'] = array_map(fn ($key) => (array) ($rows[$key] ?? throw new LogicException("Unknown project lesson {$key}.")), $keys);
            if ($slug === 'project-2') {
                $content['scenario'] .= ' The wallet fixture starts with 1,000 EGP and receives concurrent 800 and 700 EGP withdrawals.';
                $content['fixture']['wallet'] = ['currency' => 'EGP', 'balanceMinor' => 100000, 'withdrawalsMinor' => [80000, 70000]];
                $content['requirements'][] = $designs['wallet'][0];
                $content['acceptanceTests'][] = $designs['wallet'][4];
                $content['solutionGuide']['representativeCode'] = WalletTeaching::reserveSql();
            }
            if ($slug === 'delivery') {
                $content['acceptanceTests'] = ['Staging and production use the identical image digest.', 'A failing health check prevents promotion.', 'Rollback restores the previous healthy digest without rebuilding.', 'A fork workflow cannot access publishing credentials.'];
            }
            if ($slug === 'redis-incident') {
                $content['acceptanceTests'] = ['Oldest-job age stops growing once admitted load is below measured processing capacity.', 'Worker concurrency remains bounded when Redis or the provider fails.', 'Recovery does not duplicate accepted notifications.'];
            }
            DB::table('projects')->where('id', $project->id)->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), 'updated_at' => now()]);
        }
    }

    private function resources(): void
    {
        $readings = [
            'Read the chapters on testing, code review and managing code at scale. Compare unit-test boundaries and review priorities with a change you have made; explain why a passing suite is useful but incomplete evidence.',
            'Start with processes and address spaces, then concurrency, locks and persistence. Prerequisite: basic program execution. Explain why extra workers can increase waiting and why a virtual address range differs from resident memory.',
            'Practice shell pipelines, command-line tools, debugging and version control. Use a disposable local directory. Reproduce a failing command and record the inputs, exit status and smallest reliable diagnostic procedure.',
            'Study asymptotic analysis, hashing, trees, sorting and shortest paths. Prerequisite: arrays, loops and recursion. Count operations and prove the input assumptions before comparing measured runtimes.',
            'Study replication, transactions and distributed-system failure models after SQL and HTTP basics. For each proposed architecture, describe stale reads, duplicate delivery and what remains unknown after a timeout.',
            'Study storage, indexing, query execution and concurrency control. Prerequisite: SQL joins and transactions. Explain a query plan and distinguish index navigation cost from rows examined and contention.',
            'Read transaction blocks and isolation behavior, then reproduce competing sessions in PostgreSQL. Record the engine and isolation level; explain which reads share a snapshot and how the application should handle a conflict.',
            'Read method semantics, status codes and conditional requests. Prerequisite: HTTP message structure. Distinguish safe methods, idempotent effects and application-level retry identity using a lost-response example.',
            'Read SLIs, SLOs, error budgets, overload and incident response. Define eligible events and a measurement window; connect a failure signal to an owned mitigation rather than collecting an unactionable dashboard.',
            'Study behavior-preserving transformations and characterization tests. Choose one small extraction, capture its observable contract and explain the evidence that permits changing the implementation safely.',
            'Start with snapshots, staging, branching and history recovery. Work in a disposable repository. Compare revert with reset and recover an unreferenced local commit without rewriting a shared branch.',
            'Use the authorization, authentication, input validation and session-management testing sections. Prerequisite: HTTP and trust boundaries. Build a scoped positive and negative test matrix using synthetic accounts and data.',
        ];
        foreach ($readings as $index => $reading) {
            DB::table('resources')->where('slug', 'resource-'.$index)->update(['description' => json_encode(['summary' => $reading], JSON_THROW_ON_ERROR), 'updated_at' => now()]);
        }
    }

    private function reviews(): void
    {
        foreach (ContentFingerprint::TABLES as $type => $table) {
            foreach (DB::table($table)->get(['id']) as $row) {
                $hash = ContentFingerprint::for($type, $row->id);
                $review = DB::table('content_reviews')->where('resource_type', $type)->where('resource_id', $row->id)->first();
                if ($review && hash_equals($review->content_hash, $hash)) {
                    continue;
                }
                DB::table('content_reviews')->updateOrInsert(['resource_type' => $type, 'resource_id' => $row->id], [
                    'id' => $review?->id ?? (string) Str::ulid(), 'status' => $review?->status === 'editorial_reviewed' ? 'needs_update' : 'automated_verified',
                    'content_hash' => $hash, 'reviewer_id' => $review?->status === 'editorial_reviewed' ? $review->reviewer_id : null, 'reviewed_at' => null,
                    'notes' => 'Authored material and structural checks; independent editorial review is pending.',
                    'created_at' => $review?->created_at ?? now(), 'updated_at' => now(),
                ]);
            }
        }
    }
}
