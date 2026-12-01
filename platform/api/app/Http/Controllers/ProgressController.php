<?php

namespace App\Http\Controllers;

use App\Application\Learning\LearnerProgress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

final class ProgressController extends Controller
{
    public function dashboard(Request $request, LearnerProgress $progress): JsonResponse
    {
        $userId = $request->user()->getKey();
        $attempts = DB::table('attempts')->where('user_id', $userId);
        $practice = DB::table('practice_attempts')->where('user_id', $userId)->whereNotNull('completed_at');
        $practiceAverage = (clone $practice)->avg('score');
        $legacyAverage = (clone $attempts)->whereNotNull('overall_score')->avg('overall_score');
        $average = $practiceAverage ?? $legacyAverage ?? 0;

        return response()->json(['data' => [
            'completedLessons' => count($progress->completedLessonIds($userId)),
            'totalLessons' => DB::table('lessons')->whereNull('retired_at')->count(),
            'averageScore' => round((float) $average, 1),
            'bookmarkedLessons' => DB::table('bookmarks')->where('user_id', $userId)->count(),
            'attemptedQuestions' => DB::table('question_responses')->join('practice_attempts', 'practice_attempts.id', '=', 'question_responses.practice_attempt_id')
                ->where('practice_attempts.user_id', $userId)->whereNotNull('question_responses.submitted_at')->count(),
            'lessonsReadyForRetry' => (clone $practice)->where('status', 'needs_work')->distinct()->count('lesson_id'),
        ]]);
    }
}
