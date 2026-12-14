<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Note;
use App\Models\LessonGroup;
use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->validate(['q' => 'nullable|string|max:100'])['q'] ?? '');
        $tracks = Track::with(['domain', 'lessons' => fn ($query) => $query
            ->select('lessons.id', 'lessons.slug', 'lessons.level')
            ->whereNull('retired_at')
            ->with(['progress' => fn ($q) => $q->where('user_id', $request->user()->id)])])
            ->whereHas('lessons', fn ($q) => $q->whereNull('retired_at'))
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%$search%"))
            ->orderBy('position')->orderBy('id')->paginate(12)->withQueryString();

        return view('tracks', compact('tracks', 'search'));
    }

    public function show(Request $request, Track $track): View
    {
        $track->load(['groups' => fn ($q) => $q->orderBy('position')->with([
            'lessons' => fn ($q) => $q->whereNull('retired_at')->orderBy('position')->orderBy('id')
                ->select('id', 'lesson_group_id', 'slug', 'title')
                ->with(['progress' => fn ($q) => $q->where('user_id', $request->user()->id)]),
        ]), 'books:id,title']);

        return view('track', compact('track'));
    }

    public function review(Track $track, LessonGroup $group): View
    {
        $lessons = $group->lessons()->whereNull('retired_at')->orderBy('position')->orderBy('id')
            ->get(['slug', 'title', 'article']);

        return view('review', compact('track', 'group', 'lessons'));
    }

    public function lesson(Request $request, Track $track, Lesson $lesson): View
    {
        abort_if($lesson->retired_at !== null, 404);
        $owner = $request->user()->id;
        $sequence = $track->lessons()->whereNull('retired_at')->orderBy('lesson_groups.position')
            ->orderBy('lesson_groups.id')->orderBy('lessons.position')->orderBy('lessons.id')
            ->pluck('lessons.slug');
        $index = $sequence->search($lesson->slug, true);
        abort_if($index === false, 404);
        $previous = $sequence->get($index - 1);
        $next = $sequence->get($index + 1);
        $article = $lesson->article;
        $content = json_decode($article['learning_content'] ?? '{}', true, flags: JSON_THROW_ON_ERROR);
        $catalog = json_decode(file_get_contents(database_path('content/references.json')), true, flags: JSON_THROW_ON_ERROR);
        $references = array_intersect_key($catalog['sources'], array_flip($catalog['links'][$lesson->source_key] ?? []));
        if (isset($article['reviewed_reference'])) {
            $references = [[
                'url' => $article['reviewed_reference'],
                'title' => 'Reference for the worked example',
                'applicable_version' => null,
            ]];
        }
        $notes = Note::ownedBy($request->user())->where('lesson_id', $lesson->id)
            ->orderByDesc('pinned')->latest('updated_at')->orderByDesc('id')->get();
        $savedDraft = $lesson->drafts()->where('user_id', $owner)->value('answer');
        $bookmarked = DB::table('lesson_review_bookmarks')->where(['user_id' => $owner, 'lesson_id' => $lesson->id])->exists();

        $key = ['user_id' => $owner, 'lesson_id' => $lesson->id];
        DB::table('lesson_progress')->upsert(
            [$key + ['last_opened_at' => now(), 'created_at' => now(), 'updated_at' => now()]],
            ['user_id', 'lesson_id'], ['last_opened_at', 'updated_at']
        );
        $completed = DB::table('lesson_progress')->where($key)->value('completed_at') !== null;

        return view('lesson', compact('track', 'lesson', 'article', 'content', 'references', 'previous', 'next', 'notes', 'completed', 'savedDraft', 'bookmarked'));
    }

    public function completion(Request $request, Track $track, Lesson $lesson): \Illuminate\Http\RedirectResponse
    {
        abort_if($lesson->retired_at !== null, 404);
        $request->validate(['completed' => 'required|boolean']);
        $key = ['user_id' => $request->user()->id, 'lesson_id' => $lesson->id];
        if ($request->boolean('completed')) {
            DB::transaction(function () use ($key) {
                DB::table('lesson_progress')->upsert(
                    [$key + ['created_at' => now()]], ['user_id', 'lesson_id'], ['user_id']
                );
                DB::table('lesson_progress')->where($key)->whereNull('completed_at')
                    ->update(['completed_at' => now(), 'updated_at' => now()]);
            });
        } else {
            DB::table('lesson_progress')->where($key)->whereNotNull('completed_at')
                ->update(['completed_at' => null, 'updated_at' => now()]);
        }

        return redirect()->route('lessons.show', [$track->slug, $lesson->slug]);
    }

    public function note(Request $request, Track $track, Lesson $lesson): \Illuminate\Http\RedirectResponse
    {
        abort_if($lesson->retired_at !== null, 404);
        $body = $request->validate(['body' => 'required|string|max:20000'])['body'];
        DB::table('notes')->insert([
            'user_id' => $request->user()->id, 'lesson_id' => $lesson->id, 'track_id' => $track->id,
            'title' => $lesson->title, 'body' => $body, 'created_at' => now(), 'updated_at' => now(),
        ]);

        return redirect()->route('lessons.show', [$track->slug, $lesson->slug])->withFragment('notes');
    }

    public function bookmark(Request $request, Track $track, Lesson $lesson): \Illuminate\Http\RedirectResponse
    {
        abort_if($lesson->retired_at !== null, 404);
        $request->validate(['bookmarked' => ['required', 'boolean']]);
        $key = ['user_id' => $request->user()->id, 'lesson_id' => $lesson->id];
        if ($request->boolean('bookmarked')) {
            DB::table('lesson_review_bookmarks')->insertOrIgnore($key + ['created_at' => now()]);
        } else {
            DB::table('lesson_review_bookmarks')->where($key)->delete();
        }

        return to_route('lessons.show', [$track->slug, $lesson->slug])->withFragment('lesson-actions');
    }
}
