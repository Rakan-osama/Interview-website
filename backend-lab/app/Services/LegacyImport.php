<?php

namespace App\Services;

use Generator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use SplFileObject;

final class LegacyImport
{
    private const MANIFEST = 'd1329120a05ab9368790669c085c58f4b274124d78fec3e429a30df3e26fcb79';
    public string $source = 'manifest';
    private string $directory;
    private array $keys = [];
    private array $counts = [];

    public function run(string $directory): array
    {
        $this->directory = $directory;
        $manifest = file_get_contents($directory.'/manifest.json');
        if (hash('sha256', $manifest) !== self::MANIFEST) {
            throw new RuntimeException('Unreviewed manifest');
        }
        foreach (json_decode($manifest, true, flags: JSON_THROW_ON_ERROR) as $name => $meta) {
            $this->source = $name;
            if (hash_file('sha256', "$directory/$name.ndjson") !== $meta[2]) {
                throw new RuntimeException('Snapshot digest mismatch');
            }
        }
        $this->curriculum();
        $this->personal();
        $this->history();

        return $this->counts;
    }

    private function rows(string $source): Generator
    {
        $file = new SplFileObject("$this->directory/interview_platform.$source.ndjson");
        foreach ($file as $i => $line) {
            if ($line === '' || $line === false) {
                continue;
            }
            $this->source = $source.':'.($i + 1);
            yield json_decode($line, true, flags: JSON_THROW_ON_ERROR);
        }
    }

    private function id(string $table, string $key): int
    {
        return $this->keys[$table][$key] ?? throw new RuntimeException("Unmapped reference to $table");
    }

    // Insert missing keys only. A rerun must never reset a changed password or edited note.
    private function load(string $target, string $source, callable $project): void
    {
        $existing = DB::table($target)->whereNotNull('source_key')->pluck('id', 'source_key')->all();
        $pending = [];
        $bytes = 0;
        $seen = [];
        foreach ($this->rows($source) as $r) {
            $key = $r['id'];
            if (isset($seen[$key])) {
                throw new RuntimeException('Duplicate source ID');
            }
            $seen[$key] = true;
            $values = $project($r);
            if (isset($existing[$key])) {
                continue;
            }
            $size = strlen(json_encode($values, JSON_THROW_ON_ERROR));
            if ($pending && ($bytes + $size > 450000 || count($pending) >= 100)) {
                DB::table($target)->insert($pending);
                $pending = [];
                $bytes = 0;
            }
            $bytes += $size;
            $pending[] = ['source_key' => $key, 'created_at' => $r['created_at'] ?? null,
                'updated_at' => $r['updated_at'] ?? null] + $values;
        }
        if ($pending) {
            DB::table($target)->insert($pending);
        }
        $this->keys[$target] = DB::table($target)->whereNotNull('source_key')->pluck('id', 'source_key')->all();
        if (array_diff_key($seen, $this->keys[$target])) {
            throw new RuntimeException('Missing destination keys');
        }
        $this->counts[$target] = count($seen);
    }

    private function curriculum(): void
    {
        $this->load('domains', 'categories', fn ($r) => ['title' => $r['name']] + Arr::only($r, ['slug', 'position']));
        $this->load('tracks', 'tracks', fn ($r) => [
            'domain_id' => $this->id('domains', $r['category_id']),
        ] + Arr::only($r, ['slug', 'title', 'position', 'description']));
        $this->load('lesson_groups', 'tracks', fn ($r) => [
            'track_id' => $this->id('tracks', $r['id']), 'slug' => $r['slug'], 'title' => $r['title'], 'position' => 0,
        ]);
        $this->load('lessons', 'lessons', fn ($r) => [
            'lesson_group_id' => $this->id('lesson_groups', $r['track_id']),
            'article' => json_encode(Arr::except($r, ['id', 'track_id', 'title', 'slug', 'objective',
                'position', 'created_at', 'updated_at', 'retired_at', 'superseded_by_lesson_id']), JSON_THROW_ON_ERROR),
        ] + Arr::only($r, ['title', 'slug', 'objective', 'position', 'retired_at']));
        foreach ($this->rows('lessons') as $r) {
            if ($r['superseded_by_lesson_id']) {
                DB::table('lessons')->where('source_key', $r['id'])->whereNull('successor_id')
                    ->update(['successor_id' => $this->id('lessons', $r['superseded_by_lesson_id'])]);
            }
        }

        $this->load('questions', 'lesson_questions', fn ($r) => [
            'lesson_id' => $this->id('lessons', $r['lesson_id']),
        ] + Arr::only($r, ['title', 'position', 'difficulty', 'type']));
        $this->load('question_variants', 'lesson_questions', fn ($r) => [
            'question_id' => $this->id('questions', $r['id']),
            'details' => json_encode(Arr::only($r, ['context', 'artifact', 'learning_section_key', 'slug', 'version']), JSON_THROW_ON_ERROR),
        ] + Arr::only($r, ['prompt', 'answer']));
        $this->load('question_options', 'question_options', fn ($r) => [
            'question_variant_id' => $this->id('question_variants', $r['lesson_question_id']),
        ] + Arr::only($r, ['option_key', 'text', 'rationale', 'is_correct', 'position']));
    }

    private function personal(): void
    {
        $this->load('users', 'users', fn ($r) => ['timezone' => $r['planner_timezone']]
            + Arr::only($r, ['name', 'email', 'email_verified_at', 'password']));
        $links = fn ($r) => [
            'user_id' => $this->id('users', $r['user_id']),
            'lesson_id' => $r['lesson_id'] ? $this->id('lessons', $r['lesson_id']) : null,
        ];
        $this->load('notes', 'learning_notes', fn ($r) => $links($r) + ['body' => $r['preview']]
            + Arr::only($r, ['document', 'learning_date', 'title']));
        $this->load('tasks', 'study_tasks', fn ($r) => $links($r) + [
            'status' => $r['completed_at'] ? 'done' : 'todo', 'due_date' => $r['scheduled_date'],
        ] + Arr::only($r, ['position', 'title', 'completed_at']));
        $this->load('draft_answers', 'draft_answers', fn ($r) => $links($r) + ['answer' => $r['answer']]);
    }

    private function history(): void
    {
        $owners = [];
        $existing = DB::table('legacy_history')->pluck('id', 'source_key');
        foreach ([
            'attempts' => null,
            'practice_attempts' => null,
            'assessment_jobs' => ['attempts', 'attempt_id'],
            'assessment_results' => ['assessment_jobs', 'assessment_job_id'],
            'interview_sessions' => null,
            'interview_session_items' => ['interview_sessions', 'session_id'],
            'question_responses' => ['practice_attempts', 'practice_attempt_id'],
            'study_tasks' => null,
            'learning_notes' => null,
            'draft_answers' => null,
        ] as $kind => $parent) {
            foreach ($this->rows($kind) as $r) {
                $key = $kind.':'.$r['id'];
                $owner = $parent
                    ? $owners[$parent[0].':'.$r[$parent[1]]]
                    : $this->id('users', $r['user_id']);
                $owners[$key] = $owner;
                if (isset($r['lesson_id'])) {
                    $this->id('lessons', $r['lesson_id']);
                }
                if (isset($r['lesson_question_id'])) {
                    $this->id('questions', $r['lesson_question_id']);
                }
                if (! isset($existing[$key])) {
                    DB::table('legacy_history')->insert([
                        'user_id' => $owner, 'kind' => $kind, 'source_key' => $key,
                        'payload' => json_encode($r, JSON_THROW_ON_ERROR),
                    ]);
                }
                if ($kind === 'question_responses') {
                    $this->choice($r, $owner);
                }
            }
        }
        $this->counts['legacy_history'] = count($owners);
    }

    private function choice(array $r, int $owner): void
    {
        $selected = json_decode($r['response'], true, flags: JSON_THROW_ON_ERROR)['selected'] ?? [];
        if (! $selected) {
            return;
        }
        $variant = $this->id('question_variants', $r['lesson_question_id']);
        $options = DB::table('question_options')->where('question_variant_id', $variant)->get()->keyBy('option_key');
        $answers = $options->only($selected);
        if ($answers->count() !== count($selected)) {
            throw new RuntimeException('Unknown or repeated option');
        }
        $correct = $options->where('is_correct', 1)->keys()->sort()->values()->all();
        sort($selected);
        $this->counts['mcq_attempts'] = ($this->counts['mcq_attempts'] ?? 0) + 1;
        if (DB::table('mcq_attempts')->where('source_key', $r['id'])->exists()) {
            return;
        }
        $attempt = DB::table('mcq_attempts')->insertGetId([
            'source_key' => $r['id'], 'user_id' => $owner, 'question_variant_id' => $variant,
            'is_correct' => $selected === $correct, 'answered_at' => $r['submitted_at'],
        ]);
        foreach ($answers as $answer) {
            DB::table('mcq_attempt_question_option')->insert([
                'mcq_attempt_id' => $attempt, 'question_option_id' => $answer->id,
            ]);
        }
    }
}
