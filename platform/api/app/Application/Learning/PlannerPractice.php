<?php

namespace App\Application\Learning;

use App\Domain\Assessment\PracticeGrade;
use App\Models\PracticeAttempt;
use Illuminate\Support\Facades\DB;

final class PlannerPractice
{
    public const PASS_SCORE = 70;

    public static function outcome(PracticeAttempt $attempt, ?array $grade = null): ?string
    {
        if (! $attempt->completed_at) {
            return null;
        }

        if ($attempt->feedback_mode !== null) {
            $grade ??= PracticeGrade::summarize($attempt);
        }
        if ($grade['gradingPending'] ?? false) {
            return 'pending';
        }
        $score = $grade === null ? $attempt->score : $grade['score'];

        return match (true) {
            $score === null => 'ungraded',
            $score >= self::PASS_SCORE => 'passed',
            default => 'needs_work',
        };
    }

    /** Called while the attempt is locked, in the transaction that settles the grade. */
    public static function record(PracticeAttempt $attempt, ?array $grade = null): void
    {
        if ($attempt->planner_passed_at || self::outcome($attempt, $grade) !== 'passed') {
            return;
        }

        DB::table('users')->where('id', $attempt->user_id)->lockForUpdate()->value('id');
        $submittedAt = $attempt->planner_submitted_at ?? $attempt->completed_at->format('Y-m-d H:i:s.u');
        DB::table('practice_attempts')->where('id', $attempt->id)->update(['planner_passed_at' => $submittedAt]);
        $target = DB::table('lessons')->where('id', $attempt->lesson_id)->value('superseded_by_lesson_id') ?? $attempt->lesson_id;
        $lessonIds = DB::table('lessons')->where('superseded_by_lesson_id', $target)->pluck('id')->push($target);
        DB::table('study_tasks')->where('user_id', $attempt->user_id)->whereIn('lesson_id', $lessonIds)
            ->whereNull('completed_at')->where('created_at', '<=', $submittedAt)
            ->update([
                'completed_at' => $submittedAt, 'practice_attempt_id' => $attempt->id,
                'version' => DB::raw('version + 1'), 'updated_at' => StudyPlanner::timestamp(),
            ]);
    }
}
