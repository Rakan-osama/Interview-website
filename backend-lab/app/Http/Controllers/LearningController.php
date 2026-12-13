<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->validate(['q' => 'nullable|string|max:100'])['q'] ?? '');
        $tracks = DB::table('tracks')->join('lesson_groups as g', 'g.track_id', '=', 'tracks.id')
            ->join('lessons as l', 'l.lesson_group_id', '=', 'g.id')->whereNull('l.retired_at')
            ->when($search !== '', fn ($query) => $query->where('tracks.title', 'like', "%$search%"))
            ->select('tracks.id', 'tracks.title', 'tracks.slug', 'tracks.position')
            ->selectRaw('count(l.id) as lessons')
            ->groupBy('tracks.id', 'tracks.title', 'tracks.slug', 'tracks.position')
            ->orderBy('tracks.position')->orderBy('tracks.id')->paginate(12)->withQueryString();

        return view('tracks', compact('tracks', 'search'));
    }
}
