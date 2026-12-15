<?php

namespace App\Support;

use App\Enums\QuestionType;
use App\Models\Lesson;
use App\Models\QuestionVariant;

final class PracticePresentation
{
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
