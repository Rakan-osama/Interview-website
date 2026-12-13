<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $tasks = DB::table('tasks')->where('user_id', $request->user()->id)->orderBy('position')->get()->groupBy('status');

        return view('tasks', compact('tasks'));
    }
}
