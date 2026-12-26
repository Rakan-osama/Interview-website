<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Models\Note;
use App\Models\Task;
use App\Services\CurriculumProgress;
use App\Services\CurriculumReview;
use App\Services\LearningInsights;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, CurriculumProgress $curriculum, CurriculumReview $review, LearningInsights $insights): View
    {
        $user = $request->user();
        $coverage = $curriculum->for($user);
        $study = $curriculum->studyLinks($user);
        $recent = $curriculum->recent($user);
        $assessed = $curriculum->assessed($user);
        $misses = $review->missedChoices($user);
        $bookmarks = $review->bookmarks($user);
        $showRecommendation = $request->boolean('recommend');
        $recommendation = $showRecommendation ? $this->recommendation($misses, $bookmarks, $study) : null;
        $openTasks = Task::ownedBy($user)->where('status', '!=', TaskStatus::Done->value)->count();
        $notes = Note::ownedBy($user)->published()->count();

        $range = $request->integer('days', 70);
        $analytics = $insights->dashboard($user, in_array($range, [14, 28, 70], true) ? $range : 70);

        $completedTracks = $coverage['domains']->flatMap(fn ($domain) => $domain['tracks']->values())
            ->where('status', 'Completed')->pluck('slug');
        $mastered = $completedTracks->isEmpty() ? collect() : $insights->scores($user)
            ->only($completedTracks->all())->filter(fn ($score) => $score->questions >= 5 && $score->score >= 80);

        return view('dashboard', $analytics + compact('mastered',
            'coverage', 'study', 'recent', 'assessed', 'misses', 'bookmarks', 'openTasks', 'notes', 'user', 'showRecommendation', 'recommendation'
        ));
    }

    public function goal(Request $request): \Illuminate\Http\RedirectResponse
    {
        $data = $request->validate(['daily_goal' => 'present|nullable|integer|min:1|max:100']);
        $request->user()->forceFill($data)->save();

        return to_route('dashboard');
    }

    private function recommendation(Paginator $misses, Paginator $bookmarks, array $study): ?array
    {
        if ($miss = $misses->items()[0] ?? null) {
            return [
                'title' => $miss->title,
                'url' => route('practice.show', [$miss->track_slug, $miss->lesson_slug, $miss->question_variant_id]),
                'reason' => 'Your latest attempt was incorrect.',
            ];
        }
        if ($bookmark = $bookmarks->items()[0] ?? null) {
            return [
                'title' => $bookmark->title,
                'url' => route('lessons.show', [$bookmark->track_slug, $bookmark->slug]),
                'reason' => 'You bookmarked this lesson for review.',
            ];
        }
        $lesson = $study['resume'] ?? $study['next'];
        if (!$lesson) {
            return null;
        }

        return [
            'title' => $lesson['title'],
            'url' => route('lessons.show', [$lesson['track'], $lesson['lesson']]),
            'reason' => $study['resume'] ? 'You recently opened this unfinished lesson.' : 'This lesson is next in curriculum order.',
        ];
    }
}
