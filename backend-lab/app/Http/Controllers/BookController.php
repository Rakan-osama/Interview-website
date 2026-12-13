<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        return view('books', ['books' => DB::table('books')->orderBy('title')->paginate(12)]);
    }
}
