<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        $notes = DB::table('notes')->where('user_id', $request->user()->id)
            ->orderByDesc('pinned')->latest('updated_at')->paginate(15);

        return view('notes', compact('notes'));
    }
}
