<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $total = DB::table('lessons')->whereNull('retired_at')->count();
        $completed = DB::table('lesson_progress')->join('lessons', 'lessons.id', '=', 'lesson_progress.lesson_id')
            ->where('user_id', $user->id)->whereNotNull('completed_at')->whereNull('retired_at')->count();
        $openTasks = DB::table('tasks')->where('user_id', $user->id)->where('status', '!=', 'done')->whereNull('deleted_at')->count();
        $notes = DB::table('notes')->where('user_id', $user->id)->whereNull('deleted_at')->count();

        return view('dashboard', compact('total', 'completed', 'openTasks', 'notes', 'user'));
    }
}
