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
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'level' => 'nullable|in:Junior,Mid-Level,Senior,Specialized',
            'status' => 'nullable|in:unvisited,visited,completed',
            'completion' => 'nullable|in:new,started,finished',
            'domain' => 'nullable|string|max:100',
            'sort' => 'nullable|in:curriculum,title,progress,difficulty,recent',
        ]);
        $search = trim($filters['q'] ?? '');
        $level = $filters['level'] ?? '';
        $status = $filters['status'] ?? '';
        $domain = $filters['domain'] ?? '';
        $sort = $filters['sort'] ?? 'curriculum';
        $completion = $filters['completion'] ?? '';
        $rows = DB::table('lessons as l')
            ->join('lesson_groups as g', 'g.id', '=', 'l.lesson_group_id')
            ->join('tracks as t', 't.id', '=', 'g.track_id')
            ->join('domains as d', 'd.id', '=', 't.domain_id')
            ->leftJoin('lesson_progress as p', fn ($join) => $join->on('p.lesson_id', '=', 'l.id')
                ->where('p.user_id', $request->user()->id))
            ->whereNull('l.retired_at')
            ->orderBy('d.position')->orderBy('d.id')->orderBy('t.position')->orderBy('t.id')
            ->orderBy('g.position')->orderBy('g.id')->orderBy('l.position')->orderBy('l.id')
            ->get(['d.slug as domain_key', 'd.title as domain', 't.slug as track', 't.title as name', 't.description', 'g.title as module',
                'l.slug', 'l.title', 'l.level', 'p.last_opened_at', 'p.completed_at'])
            ->groupBy('track');
        $domains = $rows->map->first()->pluck('domain', 'domain_key');
        $counts = $rows->map->first()->countBy('domain_key');
        $tracks = $rows->map(function ($lessons) use ($search, $level, $status) {
            $track = $lessons->first();
            $trackMatch = $search === '' || mb_stripos(
                implode(' ', [$track->name, $track->domain, $track->description, $track->domain_key]), $search
            ) !== false;
            $matches = $lessons->filter(function ($lesson) use ($trackMatch, $search, $level, $status) {
                $lesson->state = $lesson->completed_at ? 'completed' : ($lesson->last_opened_at ? 'visited' : 'unvisited');

                $lesson->hit = $search !== '' && (mb_stripos($lesson->title, $search) !== false
                    || mb_stripos($lesson->module, $search) !== false);

                return ($trackMatch || $lesson->hit)
                    && (!$level || $level === $lesson->level) && (!$status || $status === $lesson->state);
            });
            $finance = $track->track === \App\Services\FintechCurriculum::SLUG;
            $core = $finance ? $lessons->where('level','!=','Specialized') : $lessons;
            $completed = $core->whereNotNull('completed_at')->count();
            $total = $finance ? \App\Services\FintechCurriculum::CORE_COUNT : $lessons->count();
            $recent = max($lessons->max('last_opened_at'), $lessons->max('completed_at'));
            $hits = $matches->where('hit', true);
            $choices = $hits->isNotEmpty() ? $hits : $matches;
            $resume = $choices->where('state', 'visited')->sortByDesc('last_opened_at')->first();

            $progress = $completed / $total;
            $state = $completed === $total ? 'finished' : ($completed || $lessons->whereNotNull('last_opened_at')->count() ? 'started' : 'new');
            $target = $resume ?? $choices->whereNull('completed_at')->first() ?? $choices->first();
            $number = $target ? $lessons->search($target, true) + 1 : null;
            $links = $search !== '' && !$status && !$level ? $hits : $matches;
            $levels = collect(['Junior', 'Mid-Level', 'Senior', 'Specialized'])->intersect($lessons->pluck('level'))->join(' · ');

            return compact('track', 'matches', 'completed', 'total', 'progress', 'state', 'target', 'levels', 'recent', 'number', 'links');
        })->filter(fn ($row) => $row['matches']->isNotEmpty()
            && (!$domain || $row['track']->domain_key === $domain)
            && (!$completion || $row['state'] === $completion));
        $continuing = ($search !== '' || $domain || $level || $status || $completion)
            ? collect()
            : $tracks->where('state', 'started')->sortByDesc('recent')->take(3);
        $categories = $tracks->groupBy('track.domain_key')->map(fn ($group) => match ($sort) {
            'title' => $group->sortBy('track.name', SORT_NATURAL | SORT_FLAG_CASE),
            'difficulty' => $group->sortBy(fn ($row) => match (true) {
                str_starts_with($row['levels'], 'Junior') => 0,
                str_starts_with($row['levels'], 'Mid-Level') => 1,
                str_starts_with($row['levels'], 'Senior') => 2,
                default => 3,
            }),
            'recent' => $group->sortByDesc('recent'),
            'progress' => $group->sortByDesc('progress'),
            default => $group,
        });

        $scores = app(\App\Services\LearningInsights::class)->scores($request->user());

        return view('tracks', compact('scores', 'counts', 'continuing', 'categories', 'domains', 'domain', 'search', 'level', 'status', 'completion', 'sort'));
    }

    public function show(Request $request, Track $track): View
    {
        $track->load(['groups' => fn ($q) => $q->orderBy('position')->with([
            'lessons' => fn ($q) => $q->whereNull('retired_at')->orderBy('position')->orderBy('id')
                ->select('id', 'lesson_group_id', 'slug', 'title', 'position')
                ->with(['progress' => fn ($q) => $q->where('user_id', $request->user()->id)]),
        ]), 'books:id,title']);

        if ($track->slug === \App\Services\FintechCurriculum::SLUG) {
            return view('fintech.roadmap', ['track'=>$track, 'plan'=>app(\App\Services\FintechCurriculum::class)->plan()]);
        }

        return view('track', compact('track'));
    }

    public function review(Track $track, LessonGroup $group): View
    {
        $lessons = $group->lessons()->whereNull('retired_at')->orderBy('position')->orderBy('id')
            ->get(['slug', 'title', 'source_key', 'article']);

        return view('review', compact('track', 'group', 'lessons'));
    }

    private function navigation(Track $track, int $owner)
    {
        return $track->lessons()->whereNull('retired_at')
            ->leftJoin('lesson_progress as p', fn ($join) => $join->on('p.lesson_id', '=', 'lessons.id')->where('p.user_id', $owner))
            ->orderBy('lesson_groups.position')->orderBy('lesson_groups.id')
            ->orderBy('lessons.position')->orderBy('lessons.id')
            ->get(['lessons.slug', 'lessons.title', 'p.completed_at as finished']);
    }

    public function lesson(Request $request, Track $track, Lesson $lesson): View
    {
        abort_if($lesson->retired_at !== null, 404);
        $owner = $request->user()->id;
        $navigation = $this->navigation($track, $owner);
        $sequence = $navigation->pluck('slug');
        $index = $sequence->search($lesson->slug, true);
        abort_if($index === false, 404);
        $previous = $sequence->get($index - 1);
        $next = $sequence->get($index + 1);
        $article = $lesson->article;
        $content = json_decode($article['learning_content'] ?? '{}', true, flags: JSON_THROW_ON_ERROR);
        $content = \App\Support\LessonGuide::publish($lesson->slug, $lesson->source_key, $content);
        $references = $article['sources'] ?? null;
        if (isset($article['reviewed_reference'])) {
            $references = [[
                'url' => $article['reviewed_reference'],
                'title' => 'Reference for the worked example',
                'applicable_version' => null,
            ]];
        } elseif ($references === null) {
            $catalog = json_decode(file_get_contents(database_path('content/references.json')), true, flags: JSON_THROW_ON_ERROR);
            $references = array_intersect_key($catalog['sources'], array_flip($catalog['links'][$lesson->source_key] ?? []));
        }
        $notes = Note::ownedBy($request->user())->published()->where(fn($q)=>$q->where('lesson_id',$lesson->id)->orWhereHas('additionalLessons',fn($l)=>$l->where('lessons.id',$lesson->id)))
            ->select(['id', 'title', 'schema_version', 'summary', 'favorite', 'pinned', 'is_draft', 'updated_at',
                'body_is_markdown', 'body', 'document'])
            ->with('tags:id,name,color')
            ->orderByDesc('pinned')->latest('updated_at')->orderByDesc('id')->get();
        $bookmarked = DB::table('lesson_review_bookmarks')->where(['user_id' => $owner, 'lesson_id' => $lesson->id])->exists();

        $key = ['user_id' => $owner, 'lesson_id' => $lesson->id];
        DB::table('lesson_progress')->upsert(
            [$key + ['last_opened_at' => now(), 'created_at' => now(), 'updated_at' => now()]],
            ['user_id', 'lesson_id'], ['last_opened_at', 'updated_at']
        );
        $completed = $navigation[$index]->finished !== null;

        return view('lesson', compact('track', 'lesson', 'article', 'content', 'references', 'previous', 'next', 'navigation', 'index', 'notes', 'completed', 'bookmarked'));
    }

    public function completion(Request $request, Track $track, Lesson $lesson): \Illuminate\Http\RedirectResponse
    {
        abort_if($lesson->retired_at !== null, 404);
        $request->validate(['completed' => 'required|boolean']);
        $key = ['user_id' => $request->user()->id, 'lesson_id' => $lesson->id];
        if ($request->boolean('completed')) {
            \App\Services\LessonPractice::complete($lesson, $request->user()->id);
        } else {
            DB::table('lesson_progress')->where($key)->whereNotNull('completed_at')
                ->update(['completed_at' => null, 'updated_at' => now()]);
        }

        if ($request->boolean('advance') && $request->boolean('completed')) {
            $sequence = $this->navigation($track, $request->user()->id)->pluck('slug');
            $position = $sequence->search($lesson->slug, true);
            abort_if($position === false, 404);
            $next = $sequence->get($position + 1);

            return $next ? to_route('lessons.show', [$track->slug, $next]) : to_route('tracks.show', $track->slug);
        }

        return redirect()->route('lessons.show', [$track->slug, $lesson->slug]);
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
