<?php

namespace App\Services;

use App\Enums\QuestionType;
use App\Support\LessonGuide;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class FintechCurriculum
{
    public const CORE_COUNT = 428;

    public const SLUG = 'fintech-backend-engineering';

    private function read(string $file): array
    {
        return json_decode(file_get_contents(database_path("content/fintech/$file.json")), true, flags: JSON_THROW_ON_ERROR);
    }

    public function plan(): array
    {
        $plan = $this->read('manifest');
        $topics = [];
        $next = 1;
        foreach ($plan['modules'] as $i => $module) {
            if ($module['id'] !== $i + 1 || $module['first'] !== $next || $module['last'] < $next
                || array_diff($module['dependsOn'], array_column(array_slice($plan['modules'], 0, $i), 'id'))) {
                throw new RuntimeException("Invalid sequence at topic $next");
            }
            $titles[$module['level']] ??= $this->read($module['level']);
            for (; $next <= $module['last']; $next++) {
                $topics[$next] = ['module'=>$i+1, 'level'=>$module['level'], 'title'=>$titles[$module['level']][$next]];
            }
        }
        if ($plan['modules'][24]['last'] !== self::CORE_COUNT || $next !== 545 || count($plan['modules']) !== 32 || $plan['slug'] !== self::SLUG) {
            throw new RuntimeException('Incomplete fintech manifest');
        }

        return $plan + compact('topics');
    }

    // Identity or content drift needs an explicit reviewed revision, never a silent overwrite.
    private function ensure(string $table, string $key, array $values, bool $dry): int
    {
        $row = DB::table($table)->where('source_key', $key)->first();
        if ($row) {
            foreach ($values as $column => $value) {
                if ((string) $row->$column !== (string) $value) {
                    throw new RuntimeException("Unexpected $column on $table $key");
                }
            }
            return $row->id;
        }
        if (isset($values['slug']) && DB::table($table)->where('slug', $values['slug'])->exists()) {
            throw new RuntimeException("Reserved slug collision for $key");
        }

        return $dry ? 0 : DB::table($table)->insertGetId(['source_key'=>$key, 'created_at'=>now(), 'updated_at'=>now()] + $values);
    }

    public function publish(bool $dry, ?string $batch): array
    {
        $plan = $this->plan();
        $releases = $this->read('releases');
        if ($batch !== null && !in_array($batch, $releases, true)) {
            throw new RuntimeException('Unknown release');
        }
        $catalog = $this->read('sources');
        $prompts = $lessons = [];
        foreach ($releases as $release) {
            if (!preg_match('/^B[0-9]{3}$/D', $release)) {
                throw new RuntimeException('Invalid batch name');
            }
            foreach ($this->read("batches/$release") as $entry) {
                $n = $entry['number'];
                if (!isset($plan['topics'][$n]) || isset($lessons[$n])) {
                    throw new RuntimeException("Unexpected lesson $n");
                }
                $this->validate($entry, $plan, $catalog, $prompts);
                $lessons[$n] = $entry + ['release'=>$release];
            }
        }

        return DB::transaction(function () use ($plan, $lessons, $catalog, $batch, $dry) {
            $domain = $this->ensure('domains', 'fintech:domain', [
                'title'=>'Financial Engineering', 'slug'=>'financial-engineering', 'position'=>100,
            ], $dry);
            $track = $this->ensure('tracks', 'fintech:track', [
                'domain_id'=>$domain, 'slug'=>self::SLUG, 'title'=>$plan['title'], 'description'=>$plan['description'], 'position'=>1,
            ], $dry);
            foreach ($plan['modules'] as $module) {
                $id = $module['id'];
                $groups[$id] = $this->ensure('lesson_groups', "fintech:m$id", [
                    'track_id'=>$track, 'slug'=>"fintech-module-$id", 'title'=>$module['title'], 'position'=>$id,
                ], $dry);
            }
            $counts = ['modules'=>count($groups), 'lessons'=>0, 'questions'=>0];
            foreach ($lessons as $n => $entry) {
                if ($batch !== null && $entry['release'] !== $batch) {
                    continue;
                }
                $topic = $plan['topics'][$n];
                $key = "fintech:l$n";
                $guide = $entry['guide'] + ['source'=>$key];
                $content = LessonGuide::merge(['definition'=>$entry['definition'], 'artifacts'=>[$guide['examples'][0]]], $guide, $key);
                $article = [
                    'learning_content'=>json_encode($content, JSON_THROW_ON_ERROR),
                    'sources'=>array_map(fn ($id) => $catalog[$id] + ['applicable_version'=>null], $entry['sources']),
                    'interview_question'=>$entry['questions'][0]['prompt'],
                    'model_answer'=>$entry['questions'][0]['answer']['direct'],
                ];
                $lesson = $this->ensure('lessons', $key, [
                    'lesson_group_id'=>$groups[$topic['module']], 'slug'=>"fintech-$n", 'position'=>$n,
                    'title'=>$topic['title'], 'level'=>$topic['level'], 'objective'=>$entry['objective'],
                    'article'=>json_encode($article, JSON_THROW_ON_ERROR),
                ], $dry);
                $counts['lessons']++;
                foreach ($entry['questions'] as $index => $q) {
                    $qkey = "$key:q".($index+1);
                    $question = $this->ensure('questions', $qkey, [
                        'lesson_id'=>$lesson, 'position'=>$index+1, 'title'=>$q['title'],
                        'type'=>$q['type'], 'difficulty'=>$q['difficulty'],
                    ], $dry);
                    $variant = $this->ensure('question_variants', $qkey, [
                        'question_id'=>$question, 'prompt'=>$q['prompt'],
                        'answer'=>json_encode($q['answer'], JSON_THROW_ON_ERROR),
                        'details'=>json_encode($q['details'] ?? [], JSON_THROW_ON_ERROR),
                    ], $dry);
                    foreach ($q['options'] ?? [] as $i => [$text, $correct, $reason]) {
                        $this->ensure('question_options', "$qkey:o$i", [
                            'question_variant_id'=>$variant, 'position'=>$i+1, 'option_key'=>(string) ($i+1),
                            'text'=>$text, 'is_correct'=>(int) $correct, 'rationale'=>$reason,
                        ], $dry);
                    }
                    $counts['questions']++;
                }
            }

            return $counts;
        });
    }

    private function validate(array $entry, array $plan, array $catalog, array &$seen): void
    {
        $n = $entry['number'];
        $guide = $entry['guide'];
        if (!$entry['sources'] || array_diff($entry['sources'], array_keys($catalog))
            || count($guide['ready']) < 3 || !$guide['advanced'] || blank($entry['objective']) || blank($entry['definition'])) {
            throw new RuntimeException("Missing evidence or objectives on lesson $n");
        }
        if (!$entry['questions']) {
            throw new RuntimeException("No questions on lesson $n");
        }
        $inventory = [];
        foreach ($entry['questions'] as $index => $question) {
            if (!QuestionType::from($question['type'])->isChoice()) {
                $inventory["v:fintech:l$n:q".($index+1)] = $question['prompt'];
            }
        }
        app(\App\Support\PracticeIdeas::class)->validateLesson("fintech:l$n", $inventory);
        foreach ($entry['questions'] as $q) {
            $prompt = preg_replace('/[^\pL\pN]+/u', '', mb_strtolower($q['prompt']));
            if (!$prompt || isset($seen[$prompt]) || blank($q['title']) || !in_array($q['difficulty'], $plan['difficulties'], true)) {
                throw new RuntimeException("Duplicate or invalid question on lesson $n");
            }
            $seen[$prompt] = true;
            foreach (['direct','reasoning','commonMistake','guidance','followUp'] as $field) {
                if (blank($q['answer'][$field] ?? null)) {
                    throw new RuntimeException("Missing $field on lesson $n");
                }
            }
            $type = QuestionType::from($q['type']);
            if ($type->isChoice()) {
                $options = $q['options'];
                $correct = count(array_filter(array_column($options, 1)));
                if (!$correct || $correct >= count($options) || ($type === QuestionType::SingleChoice && $correct !== 1)
                    || count(array_unique(array_column($options, 0))) !== count($options)) {
                    throw new RuntimeException("Invalid choices on lesson $n");
                }
            }
        }
    }
}
