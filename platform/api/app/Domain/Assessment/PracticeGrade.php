<?php

namespace App\Domain\Assessment;

use App\Models\LessonQuestion;
use App\Models\PracticeAttempt;
use Illuminate\Database\Eloquent\Collection;

final class PracticeGrade
{
    public static function weight(LessonQuestion $question): int
    {
        if ($question->version >= 5) {
            return (int) $question->weight;
        }

        return in_array($question->type, ['single_choice', 'multiple_choice'], true) ? 15 : 20;
    }

    public static function summarize(PracticeAttempt $attempt, ?Collection $questions = null): array
    {
        $questions ??= LessonQuestion::where('lesson_id', $attempt->lesson_id)
            ->where('version', $attempt->question_set_version)->where('is_required', true)->get(['id', 'weight', 'type', 'version']);
        $responses = $attempt->responses()->whereNotNull('submitted_at')->get()->keyBy('lesson_question_id');
        $earned = $scoredWeight = $possibleWeight = 0;
        $pending = false;
        $ungradedWritten = $gradedWritten = 0;
        foreach ($questions as $question) {
            $weight = self::weight($question);
            $possibleWeight += $weight;
            $response = $responses->get($question->id);
            $pending = $pending || ($response?->feedback['state'] ?? null) === 'pending';
            if ($response?->score !== null && $weight > 0) {
                $earned += $response->score * $weight;
                $scoredWeight += $weight;
                $gradedWritten += (int) (($response->feedback['state'] ?? null) === 'graded');
            } elseif (($response?->feedback['state'] ?? null) === 'ungraded') {
                $ungradedWritten++;
            }
        }

        return [
            'score' => $scoredWeight ? (int) round($earned / $scoredWeight) : null,
            'scoredWeight' => $scoredWeight,
            'possibleWeight' => $possibleWeight,
            'gradingPending' => $pending,
            'gradeScope' => $ungradedWritten ? ($gradedWritten ? 'partial' : 'objective') : 'full',
        ];
    }
}
