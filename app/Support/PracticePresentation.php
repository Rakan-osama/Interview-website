<?php

namespace App\Support;

use App\Enums\QuestionType;
use App\Models\Lesson;
use App\Models\QuestionVariant;
use App\Models\Track;

final class PracticePresentation
{
    private array $tracks = [];

    private function entry(string $track, Lesson $lesson, ?QuestionVariant $variant): array
    {
        if (!preg_match('/^[a-z0-9-]+$/D', $track)) {
            return [];
        }

        $file = database_path("content/practice/{$track}.json");
        $this->tracks[$track] ??= is_file($file)
            ? json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR)
            : [];
        $key = $variant ? 'v:'.$variant->source_key : 'l:'.$lesson->source_key;

        return $this->tracks[$track][$key] ?? [];
    }

    public static function card(Track $track, Lesson $lesson, ?QuestionVariant $variant): array
    {
        $choice = $variant?->question->type->isChoice();
        $entry = $choice ? [] : app(self::class)->entry($track->slug, $lesson, $variant);
        $artifact = $variant?->artifact() ?? [];
        $source = $artifact['content'] ?? '';
        if (($artifact['language'] ?? 'text') === 'text') {
            $artifact['language'] = CodeLanguage::legacyArtifact($track->slug, $lesson->slug,
                $variant?->source_key, $artifact['kind'] ?? '');
        }
        if ($artifact['language'] === 'php' && !preg_match('/<\?php|\$\w+|[;{}]|function\s+\w+\s*\(/', $source)) {
            $artifact['language'] = 'text';
        }
        if (array_key_exists('material', $entry)) {
            $artifact = ['language' => $entry['materialLanguage'] ?? 'text', 'content' => $entry['material']];
        }
        $prompt = $entry['prompt'] ?? $variant?->prompt ?? $lesson->article['interview_question'];
        $kind = $artifact['kind'] ?? '';
        $mode = $entry['mode'] ?? $variant?->details['response_mode'] ?? ($kind === 'php-practice' ? 'code' : 'written');
        if (!$choice && !$entry && !isset($variant?->details['response_mode'])
            && preg_match('/^(implement\b|write (a |the )?(php|sql|function|query|replacement for the function)\b|complete the function\b|repair the code\b)/i', $prompt)) {
            $mode = preg_match('/\b(explain|justify|describe why)\b/i', $prompt) ? 'mixed' : 'code';
        }
        $type = $choice ? 'MCQ' : ($mode === 'written' ? 'Thinking' : 'Coding');
        $language = $entry['language'] ?? $artifact['language'];
        if ($type === 'Coding' && $language === 'text') {
            $language = preg_match('/\b(sql|query)\b/i', $prompt) ? 'sql' : 'php';
        }
        $starter = $type === 'Coding' ? ($entry['starter'] ?? (in_array($kind, ['php-practice', 'code'], true) ? $source : '')) : '';
        if ($starter && $language === 'php' && !str_contains($starter, '<?')) {
            $starter = "<?php\n".$starter;
        }
        if ($entry['separateChecks'] ?? false) {
            unset($artifact['checks']);
        } elseif (($entry['includeChecks'] ?? false) && filled($artifact['checks'] ?? null)) {
            $starter = self::withChecks($starter, $artifact['checks']);
            unset($artifact['checks']);
        }
        $format = match (true) {
            $choice => $variant->question->type->label(),
            $type === 'Coding' => 'Coding',
            preg_match('/\b(output|print[s]?|echo|predict)\b/i', $prompt) && $source !== '' => 'Output prediction',
            $artifact['language'] === 'sql' => 'SQL analysis',
            $variant?->question->type === QuestionType::FeatureDesign => 'System design',
            $variant?->question->type === QuestionType::ProductionIncident => 'Incident response',
            default => 'Thinking',
        };

        return compact('variant', 'artifact', 'type', 'language', 'starter', 'prompt', 'format') + [
            'id' => $variant?->id ?? 'lesson',
            'generic' => $entry['generic'] ?? false,
            'explain' => !$choice && $mode === 'mixed',
            'runnable' => $language === 'php' && !($entry['guided'] ?? false)
                && !preg_match('/vendor\/autoload|sqlite:|Illuminate\\\\|STDIN|^use App\\\\/m', $starter),
            'editMaterial' => !isset($entry['starter']) && filled($starter),
        ];
    }

    public static function solution(Track $track, Lesson $lesson, ?QuestionVariant $variant): array
    {
        $entry = app(self::class)->entry($track->slug, $lesson, $variant);
        $reference = $variant?->referenceAnswer() ?? [
            'direct' => $lesson->article['model_answer'],
            'commonMistake' => $lesson->article['common_mistake'] ?? null,
        ];
        if ($entry['generic'] ?? false) {
            $reference = ['direct' => $lesson->article['model_answer']];
        }
        if (isset($entry['reference']['direct']) && $entry['reference']['direct'] !== ($reference['direct'] ?? null)) {
            // Avoid appending the prior task's explanation to a replacement answer.
            $reference = [];
        }

        $reference = array_filter(($entry['reference'] ?? []) + $reference, fn ($value) => filled($value));
        if (($entry['includeChecks'] ?? false) && isset($reference['code']) && filled($variant?->artifact()['checks'] ?? null)) {
            $reference['code'] = self::withChecks($reference['code'], $variant->artifact()['checks']);
        }

        return $reference;
    }

    private static function withChecks(string $code, string $checks): string
    {
        return rtrim($code)."\n\n// Regression checks\n".trim($checks)."\n";
    }
}
