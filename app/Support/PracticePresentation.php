<?php

namespace App\Support;

use App\Enums\QuestionType;
use App\Models\Lesson;
use App\Models\QuestionVariant;
use App\Models\Track;

final class PracticePresentation
{
    public static function card(Track $track, Lesson $lesson, ?QuestionVariant $variant): array
    {
        if (!$variant) {
            return ['id'=>'lesson', 'type'=>'Thinking', 'variant'=>null, 'artifact'=>[],
                'starter'=>'', 'prompt'=>$lesson->article['interview_question'], 'generic'=>false];
        }
        $artifact = $variant->artifact();
        $source = $artifact['content'] ?? '';
        if (($artifact['language'] ?? 'text') === 'text') {
            $artifact['language'] = CodeLanguage::legacyArtifact($track->slug, $lesson->slug,
                $variant->source_key, $artifact['kind'] ?? '');
        }
        if ($artifact['language'] === 'php' && !preg_match('/<\?php|\$\w+|[;{}]|function\s+\w+\s*\(/', $source)) {
            $artifact['language'] = 'text';
        }
        $presentation = self::for($lesson, $variant, $artifact, $track->slug);
        $implementation = ($artifact['kind'] ?? '') === 'php-practice'
            || ($presentation['format'] === 'Implementation' && ($artifact['kind'] ?? 'code') === 'code')
            || preg_match('/^(implement|write (a |the )?(php|sql|function|query)|complete the function|repair the code)\b/i', $presentation['prompt']);
        $type = $variant->question->type->isChoice() ? 'MCQ' : ($implementation ? 'Coding' : 'Thinking');
        $starter = $type === 'Coding' && CodeLanguage::mode($artifact['language'], $source) ? $source : '';
        if ($type==='Coding' && $artifact['language']==='text') {
            $artifact['language'] = preg_match('/\b(sql|query)\b/i',$presentation['prompt']) ? 'sql' : 'php';
        }
        if ($starter && $artifact['language'] === 'php' && !str_contains($starter, '<?')) {
            $starter = "<?php\n".$starter;
        }

        return compact('variant','artifact','type','starter') + ['id'=>$variant->id,
            'prompt'=>$presentation['prompt'], 'generic'=>$presentation['generic']];
    }

    public static function for(Lesson $lesson, QuestionVariant $variant, array $artifact, string $track): array
    {
        $type = $variant->question->type;
        $prompt = $variant->prompt;
        $source = trim($artifact['content'] ?? '');
        $stub = preg_match('~^function\s+\w+\s*\(.*?\).*?\{\s*(?://[^\n]*\s*)?\}$~s', $source);
        $generic = $type === QuestionType::ArtifactAnalysis && (
            str_starts_with($prompt, 'Review this ') && str_contains($prompt, 'protected invariant')
            || str_starts_with($prompt, 'Diagnose the central reasoning mistake')
        );
        $format = match (true) {
            preg_match('/\b(output|print[s]?|echo|predict)\b/i', $prompt) && $source !== '' => 'Output prediction',
            $type->isChoice() => $type->label(),
            (bool) $stub => 'Implementation',
            ($artifact['language'] ?? '') === 'sql' || preg_match('/\b(SELECT|SQL|JOIN)\b/i', $source) => 'SQL analysis',
            $type === QuestionType::FeatureDesign || str_starts_with($track, 'system-design') => 'System design',
            $type === QuestionType::ProductionIncident => 'Incident response',
            $type === QuestionType::ArtifactAnalysis && $source !== '' => 'Evidence review',
            default => $type->label(),
        };
        $reference = $type->isChoice() ? [] : $variant->referenceAnswer();
        if ($generic && $lesson->objective) {
            $prompt = $stub
                ? "Implement the supplied signature for {$lesson->title}. State the input contract and show an edge case with its expected result."
                : $lesson->objective.' Explain your reasoning using the supplied evidence.';
            if ($lesson->slug === 'two-sum-with-stable-indices-0') {
                $prompt = 'Return distinct original indices or null. Keep the earliest matching index. Trace [3, 3] and [3] with target 6, then justify the time and space cost.';
            }
            $example = json_decode($lesson->article['learning_content'] ?? '{}', true);
            $reference = array_filter([
                'direct' => $example['definition'] ?? $lesson->article['explanation'] ?? $reference['direct'] ?? null,
                'reasoning' => $lesson->article['model_answer'] ?? null,
                'code' => $stub ? ($example['artifacts'][0]['content'] ?? null) : null,
                'guidance' => $stub ? 'Compare the algorithm and edge cases. The worked example may use a different function name.' : null,
            ]) ?: $reference;
        }

        return compact('format', 'prompt', 'generic', 'reference');
    }
}
