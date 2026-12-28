<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Note;
use App\Models\QuestionVariant;
use App\Models\Task;
use App\Models\Track;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

final class SearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $term = $request->validate(['q' => 'required|string|min:2|max:100'])['q'];
        $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';
        $tracks = Track::whereHas('lessons', fn ($query) => $query->whereNull('retired_at'))
            ->whereRaw("title LIKE ? ESCAPE '!'", [$like])->orderBy('title')->limit(5)->get(['title','slug']);
        $lessons = DB::table('lessons as l')
            ->join('lesson_groups as g', 'g.id', '=', 'l.lesson_group_id')
            ->join('tracks as t', 't.id', '=', 'g.track_id')
            ->whereNull('l.retired_at')->whereRaw("l.title LIKE ? ESCAPE '!'", [$like])
            ->orderBy('l.title')->limit(5)->get(['l.title','l.slug','t.slug as track']);
        // Cache only public curriculum matches. Always query personal notes and tasks as the signed-in learner.
        $questions = Cache::remember('question-links:'.hash('sha256', $term), 60, fn () => QuestionVariant::forRoutinePractice(null, true)
            ->join('questions as q', 'q.id', '=', 'question_variants.question_id')
            ->join('lessons as l', 'l.id', '=', 'q.lesson_id')
            ->join('lesson_groups as g', 'g.id', '=', 'l.lesson_group_id')
            ->join('tracks as t', 't.id', '=', 'g.track_id')
            ->whereNull('l.retired_at')
            ->whereRaw("(q.title LIKE ? ESCAPE '!' OR question_variants.prompt LIKE ? ESCAPE '!')", [$like, $like])
            ->orderBy('q.title')->orderBy('question_variants.id')->limit(5)
            ->toBase()->get(['q.title','l.slug','t.slug as track','question_variants.id'])
            ->map(fn ($row) => (array) $row)->all());
        $link = static fn ($row, $route, ...$params) => [
            'title' => $row->title,
            'url' => route($route, $params, false),
        ];
        $items = collect([
            'Tracks' => $tracks->map(fn ($row) => $link($row, 'tracks.show', $row->slug)),
            'Lessons' => $lessons->map(fn ($row) => $link($row, 'lessons.show', $row->track, $row->slug)),
            'Questions' => collect($questions)->map(fn ($row) => $link((object) $row, 'practice.show', $row['track'], $row['slug'], $row['id'])),
        ]);
        foreach ([
            'Books' => [Book::query(), 'books.show'],

            'Tasks' => [Task::ownedBy($request->user()), 'tasks.edit'],
        ] as $label => [$query, $route]) {
            $items[$label] = $query->whereRaw("title LIKE ? ESCAPE '!'", [$like])->orderBy('title')
                ->limit(5)->get(['id','title'])->map(fn ($row) => $link($row, $route, $row->id));
        }

        $notes=Note::ownedBy($request->user())->published()->select('id','title');
        \App\Services\Notes\LibraryQuery::search($notes,$term,$request->user());
        \App\Services\Notes\LibraryQuery::rank($notes,$term);
        \App\Services\Notes\LibraryQuery::snippet($notes,$term);
        $items['Notes']=$notes->orderBy('id')->limit(5)->get()->map(fn($row)=>$link($row,'notes.show',$row->id)+['snippet'=>$row->excerpt]);
        return response()->json($items->filter->isNotEmpty())->header('Cache-Control', 'private, no-store');
    }
}
