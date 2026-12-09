<?php

namespace App\Application\Learning;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class DashboardAnalytics
{
    private const QUESTION_TYPES = [
        'short_answer' => ['Foundation explanation', 'Practice stating the guarantee, assumptions, and evidence in a concise answer.'],
        'single_choice' => ['Single-answer decisions', 'Slow down and compare every option with the exact guarantee in the prompt.'],
        'multiple_choice' => ['Multiple-select reasoning', 'Evaluate every option independently and reject choices that hide failure or ignore constraints.'],
        'artifact_analysis' => ['Code and artifact analysis', 'Name the violated invariant, the smallest correction, and a test that proves the change.'],
        'feature_design' => ['Feature design', 'Start from constraints and invariants, then make ownership, failure behavior, and verification explicit.'],
        'production_incident' => ['Production incidents', 'Separate mitigation, diagnosis, safe recovery, monitoring, and prevention in your response.'],
    ];

    private const DIFFICULTIES = [
        'foundation' => 'Foundation',
        'applied' => 'Applied',
        'production' => 'Production',
        'staff' => 'Staff',
    ];

    public function __construct(private readonly LearnerProgress $progress) {}

    public function forUser(string $userId): array
    {
        $activeLessonIds = DB::table('lessons')->whereNull('retired_at')->pluck('id');
        $completedLessonIds = collect($this->progress->completedLessonIds($userId))->intersect($activeLessonIds)->values();
        $totalLessons = $activeLessonIds->count();
        $practiceAttempts = DB::table('practice_attempts')->where('user_id', $userId)
            ->get(['id', 'lesson_id', 'status', 'score', 'question_set_version', 'completed_at', 'created_at', 'updated_at']);
        $completedPractice = $practiceAttempts->whereNotNull('completed_at');
        $legacyAttempts = DB::table('attempts')->where('user_id', $userId)
            ->get(['id', 'lesson_id', 'overall_score', 'created_at', 'updated_at']);
        $latestAttempts = $this->latestByLesson($practiceAttempts);
        $latestAttemptIds = $latestAttempts->pluck('id')->all();
        $lessonScores = $this->lessonScores($completedPractice, $legacyAttempts);
        $responses = $this->latestResponses($latestAttemptIds);
        $performanceByType = $this->performance($responses, 'type', self::QUESTION_TYPES);
        $performanceByDifficulty = $this->performance($responses, 'difficulty', collect(self::DIFFICULTIES)
            ->mapWithKeys(fn (string $label, string $key): array => [$key => [$label, 'Build confidence at this level before increasing the scenario complexity.']])->all());
        $competencies = $this->competencyProgress($completedLessonIds, $lessonScores);
        $tracks = $this->trackProgress($completedLessonIds, $latestAttempts, $lessonScores);
        $retryLessons = $this->retryLessons($latestAttempts);
        $recentAttempts = $this->recentAttempts($userId);
        $momentum = $this->momentum($userId, $practiceAttempts, $legacyAttempts);

        $practiceAverage = $completedPractice->whereNotNull('score')->avg('score');
        $legacyAverage = $legacyAttempts->whereNotNull('overall_score')->avg('overall_score');
        $averageScore = round((float) ($practiceAverage ?? $legacyAverage ?? 0), 1);
        $passedPracticeSets = $completedPractice->where('status', 'passed')->count();
        $completedPracticeSets = $completedPractice->count();
        $attemptedQuestions = DB::table('question_responses')
            ->join('practice_attempts', 'practice_attempts.id', '=', 'question_responses.practice_attempt_id')
            ->where('practice_attempts.user_id', $userId)->whereNotNull('question_responses.submitted_at')->count();

        $summary = [
            'completedLessons' => $completedLessonIds->count(),
            'totalLessons' => $totalLessons,
            'completionPercentage' => $totalLessons > 0 ? (int) round($completedLessonIds->count() * 100 / $totalLessons) : 0,
            'averageScore' => $averageScore,
            'bookmarkedLessons' => DB::table('bookmarks')->where('user_id', $userId)->count(),
            'attemptedQuestions' => $attemptedQuestions,
            'lessonsReadyForRetry' => $retryLessons->count(),
            'completedPracticeSets' => $completedPracticeSets,
            'passedPracticeSets' => $passedPracticeSets,
            'practicePassRate' => $completedPracticeSets > 0 ? (int) round($passedPracticeSets * 100 / $completedPracticeSets) : null,
            'tracksStarted' => $tracks->where('started', true)->count(),
            'totalTracks' => $tracks->count(),
        ];

        return [
            ...$summary,
            'summary' => $summary,
            'momentum' => $momentum,
            'performanceByType' => $performanceByType->values(),
            'performanceByDifficulty' => $performanceByDifficulty->values(),
            'competencies' => $competencies->values(),
            'trackProgress' => $tracks->values(),
            'strengths' => $this->strengths($performanceByType, $competencies),
            'improvementAreas' => $this->improvementAreas($performanceByType, $competencies, $retryLessons),
            'recommendations' => $this->recommendations($completedLessonIds, $retryLessons, $performanceByType),
            'recentAttempts' => $recentAttempts,
            'analysisBasis' => [
                'method' => 'Question and competency scores use the latest practice attempt for each lesson. Completion also includes retained legacy attempts and completed drafts.',
                'scoredQuestions' => $responses->count(),
                'scoredLessons' => $latestAttempts->whereNotNull('score')->count(),
            ],
        ];
    }

    private function latestByLesson(Collection $attempts): Collection
    {
        return $attempts->sortByDesc('created_at')->groupBy('lesson_id')->map(fn (Collection $items) => $items->first())->values();
    }

    private function lessonScores(Collection $practiceAttempts, Collection $legacyAttempts): Collection
    {
        $scores = $practiceAttempts->whereNotNull('score')->sortByDesc('created_at')->groupBy('lesson_id')
            ->map(fn (Collection $items): int => (int) $items->first()->score);
        $legacyAttempts->whereNotNull('overall_score')->sortByDesc('created_at')->groupBy('lesson_id')
            ->each(function (Collection $items, string $lessonId) use ($scores): void {
                if (! $scores->has($lessonId)) {
                    $scores->put($lessonId, (int) $items->first()->overall_score);
                }
            });

        return $scores;
    }

    private function latestResponses(array $attemptIds): Collection
    {
        if ($attemptIds === []) {
            return collect();
        }

        return DB::table('question_responses')
            ->join('lesson_questions', 'lesson_questions.id', '=', 'question_responses.lesson_question_id')
            ->whereIn('question_responses.practice_attempt_id', $attemptIds)
            ->whereNotNull('question_responses.submitted_at')
            ->get(['question_responses.practice_attempt_id', 'question_responses.score', 'lesson_questions.type', 'lesson_questions.difficulty']);
    }

    private function performance(Collection $responses, string $groupKey, array $definitions): Collection
    {
        return collect($definitions)->map(function (array $definition, string $key) use ($responses, $groupKey): array {
            $evidence = $responses->where($groupKey, $key)->whereNotNull('score');
            $average = $evidence->isEmpty() ? null : round((float) $evidence->avg('score'), 1);

            return [
                'key' => $key,
                'label' => $definition[0],
                'attempted' => $evidence->count(),
                'averageScore' => $average,
                'status' => $this->scoreStatus($average),
                'recommendation' => $definition[1],
            ];
        });
    }

    private function competencyProgress(Collection $completedIds, Collection $lessonScores): Collection
    {
        $rows = DB::table('competencies')
            ->leftJoin('competency_modules', 'competency_modules.competency_id', '=', 'competencies.id')
            ->leftJoin('competency_module_lesson', 'competency_module_lesson.competency_module_id', '=', 'competency_modules.id')
            ->leftJoin('lessons', 'lessons.id', '=', 'competency_module_lesson.lesson_id')
            ->whereNull('lessons.retired_at')
            ->orderBy('competencies.position')
            ->get(['competencies.id', 'competencies.slug', 'competencies.title', 'competencies.position', 'lessons.id as lesson_id']);

        return $rows->groupBy('id')->map(function (Collection $items) use ($completedIds, $lessonScores): array {
            $first = $items->first();
            $lessonIds = $items->pluck('lesson_id')->filter()->unique()->values();
            $completed = $lessonIds->intersect($completedIds)->count();
            $scores = $lessonIds->map(fn (string $id) => $lessonScores->get($id))->filter(fn ($score) => $score !== null);
            $average = $scores->isEmpty() ? null : round((float) $scores->avg(), 1);

            return [
                'slug' => $first->slug,
                'title' => $first->title,
                'position' => (int) $first->position,
                'completedLessons' => $completed,
                'totalLessons' => $lessonIds->count(),
                'completionPercentage' => $lessonIds->isNotEmpty() ? (int) round($completed * 100 / $lessonIds->count()) : 0,
                'averageScore' => $average,
                'evidenceLessons' => $scores->count(),
                'status' => $average === null && $completed === 0 ? 'not_started' : $this->scoreStatus($average),
            ];
        })->sortBy('position')->values();
    }

    private function trackProgress(Collection $completedIds, Collection $latestAttempts, Collection $lessonScores): Collection
    {
        $attemptedLessonIds = $latestAttempts->pluck('lesson_id');
        $rows = DB::table('tracks')->leftJoin('lessons', 'lessons.track_id', '=', 'tracks.id')
            ->whereNull('lessons.retired_at')->orderBy('tracks.position')
            ->get(['tracks.id', 'tracks.slug', 'tracks.title', 'tracks.position', 'lessons.id as lesson_id']);

        return $rows->groupBy('id')->map(function (Collection $items) use ($completedIds, $attemptedLessonIds, $lessonScores): array {
            $first = $items->first();
            $lessonIds = $items->pluck('lesson_id')->filter()->unique()->values();
            $completed = $lessonIds->intersect($completedIds)->count();
            $scores = $lessonIds->map(fn (string $id) => $lessonScores->get($id))->filter(fn ($score) => $score !== null);

            return [
                'slug' => $first->slug,
                'title' => $first->title,
                'position' => (int) $first->position,
                'completedLessons' => $completed,
                'totalLessons' => $lessonIds->count(),
                'completionPercentage' => $lessonIds->isNotEmpty() ? (int) round($completed * 100 / $lessonIds->count()) : 0,
                'averageScore' => $scores->isEmpty() ? null : round((float) $scores->avg(), 1),
                'started' => $completed > 0 || $lessonIds->intersect($attemptedLessonIds)->isNotEmpty(),
            ];
        })->sortBy('position')->values();
    }

    private function retryLessons(Collection $latestAttempts): Collection
    {
        $retryIds = $latestAttempts->where('status', 'needs_work')->pluck('lesson_id');
        if ($retryIds->isEmpty()) {
            return collect();
        }
        $attemptsByLesson = $latestAttempts->keyBy('lesson_id');

        return DB::table('lessons')->join('tracks', 'tracks.id', '=', 'lessons.track_id')
            ->whereNull('lessons.retired_at')->whereIn('lessons.id', $retryIds)->get([
                'lessons.id', 'lessons.slug', 'lessons.title', 'tracks.slug as track_slug', 'tracks.title as track_title',
            ])->map(function (object $lesson) use ($attemptsByLesson): array {
                $attempt = $attemptsByLesson[$lesson->id];

                return [
                    'lessonId' => $lesson->id,
                    'title' => $lesson->title,
                    'trackTitle' => $lesson->track_title,
                    'score' => (int) ($attempt->score ?? 0),
                    'href' => "/tracks/{$lesson->track_slug}/lessons/{$lesson->slug}",
                ];
            })->sortBy('score')->values();
    }

    private function recentAttempts(string $userId): Collection
    {
        $practice = DB::table('practice_attempts')->join('lessons', 'lessons.id', '=', 'practice_attempts.lesson_id')
            ->join('tracks', 'tracks.id', '=', 'lessons.track_id')->where('practice_attempts.user_id', $userId)
            ->orderByDesc('practice_attempts.updated_at')->limit(8)->get([
                'practice_attempts.id', 'practice_attempts.lesson_id', 'practice_attempts.status', 'practice_attempts.score',
                'practice_attempts.question_set_version', 'practice_attempts.completed_at', 'practice_attempts.updated_at',
                'lessons.slug as lesson_slug', 'lessons.title as lesson_title', 'tracks.slug as track_slug', 'tracks.title as track_title',
            ]);
        $practiceIds = $practice->pluck('id');
        $submitted = $practiceIds->isEmpty() ? collect() : DB::table('question_responses')->whereIn('practice_attempt_id', $practiceIds)
            ->whereNotNull('submitted_at')->selectRaw('practice_attempt_id, count(*) as total')->groupBy('practice_attempt_id')->pluck('total', 'practice_attempt_id');
        $questionTotals = $practice->isEmpty() ? collect() : DB::table('lesson_questions')
            ->whereIn('lesson_id', $practice->pluck('lesson_id'))->where('is_required', true)
            ->get(['lesson_id', 'version'])->groupBy(fn (object $row): string => "{$row->lesson_id}:{$row->version}")->map->count();

        $practiceRows = $practice->map(function (object $attempt) use ($submitted, $questionTotals): array {
            $total = (int) $questionTotals->get("{$attempt->lesson_id}:{$attempt->question_set_version}", 0);
            $answered = (int) $submitted->get($attempt->id, 0);

            return [
                'id' => $attempt->id,
                'kind' => 'practice',
                'lessonTitle' => $attempt->lesson_title,
                'trackTitle' => $attempt->track_title,
                'href' => "/tracks/{$attempt->track_slug}/lessons/{$attempt->lesson_slug}?tab=practice&history=1&attempt={$attempt->id}",
                'status' => $attempt->status,
                'score' => $attempt->score === null ? null : (int) $attempt->score,
                'submittedQuestions' => $answered,
                'totalQuestions' => $total,
                'activityAt' => $attempt->updated_at,
            ];
        });

        $legacyRows = DB::table('attempts')->join('lessons', 'lessons.id', '=', 'attempts.lesson_id')
            ->join('tracks', 'tracks.id', '=', 'lessons.track_id')->where('attempts.user_id', $userId)
            ->orderByDesc('attempts.updated_at')->limit(6)->get([
                'attempts.id', 'attempts.overall_score', 'attempts.updated_at', 'lessons.slug as lesson_slug',
                'lessons.title as lesson_title', 'tracks.slug as track_slug', 'tracks.title as track_title',
            ])->map(fn (object $attempt): array => [
                'id' => $attempt->id,
                'kind' => 'legacy',
                'lessonTitle' => $attempt->lesson_title,
                'trackTitle' => $attempt->track_title,
                'href' => "/tracks/{$attempt->track_slug}/lessons/{$attempt->lesson_slug}",
                'status' => 'completed',
                'score' => $attempt->overall_score === null ? null : (int) $attempt->overall_score,
                'submittedQuestions' => null,
                'totalQuestions' => null,
                'activityAt' => $attempt->updated_at,
            ]);

        return $practiceRows->concat($legacyRows)->sortByDesc('activityAt')->take(6)->values();
    }

    private function momentum(string $userId, Collection $practiceAttempts, Collection $legacyAttempts): array
    {
        $now = CarbonImmutable::now();
        $responses = DB::table('question_responses')->join('practice_attempts', 'practice_attempts.id', '=', 'question_responses.practice_attempt_id')
            ->where('practice_attempts.user_id', $userId)->whereNotNull('question_responses.submitted_at')
            ->get(['question_responses.submitted_at']);
        $draftTimes = DB::table('draft_answers')->where('user_id', $userId)->pluck('updated_at');
        $activityTimes = $practiceAttempts->pluck('updated_at')->concat($legacyAttempts->pluck('updated_at'))->concat($draftTimes)
            ->filter()->map(fn ($value): CarbonImmutable => CarbonImmutable::parse((string) $value));
        $activityDates = $activityTimes->filter(fn (CarbonImmutable $date): bool => $date->greaterThanOrEqualTo($now->subDays(29)->startOfDay()))
            ->map(fn (CarbonImmutable $date): string => $date->toDateString())->unique();
        $thisWeek = $responses->filter(fn (object $response): bool => CarbonImmutable::parse($response->submitted_at)->greaterThanOrEqualTo($now->subDays(7)))->count();
        $previousWeek = $responses->filter(function (object $response) use ($now): bool {
            $date = CarbonImmutable::parse($response->submitted_at);

            return $date->greaterThanOrEqualTo($now->subDays(14)) && $date->lessThan($now->subDays(7));
        })->count();

        return [
            'currentStreakDays' => $this->currentStreak($activityDates, $now),
            'activeDaysLast30' => $activityDates->count(),
            'questionsThisWeek' => $thisWeek,
            'questionsPreviousWeek' => $previousWeek,
            'weeklyChangePercentage' => $previousWeek > 0 ? (int) round(($thisWeek - $previousWeek) * 100 / $previousWeek) : ($thisWeek > 0 ? 100 : 0),
            'lastActivityAt' => $activityTimes->sortDesc()->first()?->toIso8601String(),
        ];
    }

    private function currentStreak(Collection $dates, CarbonImmutable $now): int
    {
        $lookup = $dates->flip();
        $cursor = $now->startOfDay();
        if (! $lookup->has($cursor->toDateString())) {
            $cursor = $cursor->subDay();
        }
        $streak = 0;
        while ($lookup->has($cursor->toDateString())) {
            $streak++;
            $cursor = $cursor->subDay();
        }

        return $streak;
    }

    private function strengths(Collection $performance, Collection $competencies): Collection
    {
        $questionStrengths = $performance->filter(fn (array $item): bool => $item['attempted'] > 0 && $item['averageScore'] >= 80)
            ->map(fn (array $item): array => [
                'key' => "question:{$item['key']}", 'title' => $item['label'], 'score' => $item['averageScore'],
                'evidence' => "Based on {$item['attempted']} scored question".($item['attempted'] === 1 ? '' : 's').'.',
            ]);
        $competencyStrengths = $competencies->filter(fn (array $item): bool => $item['evidenceLessons'] > 0 && $item['averageScore'] >= 80)
            ->map(fn (array $item): array => [
                'key' => "competency:{$item['slug']}", 'title' => $item['title'], 'score' => $item['averageScore'],
                'evidence' => "Based on {$item['evidenceLessons']} scored lesson".($item['evidenceLessons'] === 1 ? '' : 's').'.',
            ]);

        return $questionStrengths->concat($competencyStrengths)->sortByDesc('score')->take(4)->values();
    }

    private function improvementAreas(Collection $performance, Collection $competencies, Collection $retryLessons): Collection
    {
        $areas = $retryLessons->map(fn (array $lesson): array => [
            'key' => "lesson:{$lesson['lessonId']}", 'kind' => 'lesson', 'title' => $lesson['title'], 'score' => $lesson['score'],
            'evidence' => "The latest full practice set scored {$lesson['score']}%, below the 70% pass mark.",
            'recommendation' => 'Review the feedback gaps, then retry the six-question set.', 'href' => $lesson['href'],
        ]);
        $questionAreas = $performance->filter(fn (array $item): bool => $item['attempted'] > 0 && $item['averageScore'] < 70)
            ->map(fn (array $item): array => [
                'key' => "question:{$item['key']}", 'kind' => 'question_type', 'title' => $item['label'], 'score' => $item['averageScore'],
                'evidence' => "Average {$item['averageScore']}% across {$item['attempted']} scored question".($item['attempted'] === 1 ? '' : 's').'.',
                'recommendation' => $item['recommendation'], 'href' => '/tracks',
            ]);
        $competencyAreas = $competencies->filter(fn (array $item): bool => $item['evidenceLessons'] > 0 && $item['averageScore'] < 70)
            ->map(fn (array $item): array => [
                'key' => "competency:{$item['slug']}", 'kind' => 'competency', 'title' => $item['title'], 'score' => $item['averageScore'],
                'evidence' => "Average {$item['averageScore']}% across {$item['evidenceLessons']} scored lesson".($item['evidenceLessons'] === 1 ? '' : 's').'.',
                'recommendation' => 'Revisit the competency path and practice its lowest-scoring lesson.', 'href' => "/competencies/{$item['slug']}",
            ]);

        return $areas->concat($questionAreas)->concat($competencyAreas)->unique('key')->sortBy('score')->take(5)->values();
    }

    private function recommendations(Collection $completedIds, Collection $retryLessons, Collection $performance): Collection
    {
        $items = $retryLessons->take(2)->map(fn (array $lesson): array => [
            'kind' => 'retry', 'title' => "Retry {$lesson['title']}",
            'reason' => "Your latest score was {$lesson['score']}%. Review the feedback, then prove the missing guarantees.",
            'actionLabel' => 'Review and retry', 'href' => $lesson['href'],
        ]);

        $nextLesson = DB::table('lessons')->join('tracks', 'tracks.id', '=', 'lessons.track_id')
            ->whereNull('lessons.retired_at')->when($completedIds->isNotEmpty(), fn ($query) => $query->whereNotIn('lessons.id', $completedIds))
            ->orderBy('tracks.position')->orderBy('lessons.position')->first([
                'lessons.slug', 'lessons.title', 'tracks.slug as track_slug', 'tracks.title as track_title',
            ]);
        if ($nextLesson) {
            $items->push([
                'kind' => 'next_lesson', 'title' => "Continue with {$nextLesson->title}",
                'reason' => "Build the next part of your {$nextLesson->track_title} path with a focused lesson and practice set.",
                'actionLabel' => 'Open lesson', 'href' => "/tracks/{$nextLesson->track_slug}/lessons/{$nextLesson->slug}",
            ]);
        }

        $weakestType = $performance->filter(fn (array $item): bool => $item['attempted'] > 0)->sortBy('averageScore')->first();
        if ($weakestType && $items->count() < 3) {
            $items->push([
                'kind' => 'skill', 'title' => "Improve {$weakestType['label']}",
                'reason' => $weakestType['recommendation'], 'actionLabel' => 'Choose a practice lesson', 'href' => '/tracks',
            ]);
        }

        return $items->unique('title')->take(3)->values();
    }

    private function scoreStatus(?float $score): string
    {
        if ($score === null) {
            return 'not_started';
        }
        if ($score >= 80) {
            return 'strong';
        }
        if ($score >= 70) {
            return 'on_track';
        }

        return 'focus';
    }
}
