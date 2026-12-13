<?php

use App\Http\Controllers\SessionController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/tracks', [LearningController::class, 'index'])->name('tracks');
    Route::get('/notes', [NoteController::class, 'index'])->name('notes');
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks');
    Route::get('/books', [BookController::class, 'index'])->name('books');
    Route::redirect('/dashboard', '/');
    Route::redirect('/progress', '/');
    Route::redirect('/planner', '/tasks');
    Route::redirect('/resources', '/books');
    foreach (['concepts', 'guides', 'projects', 'competencies', 'questions', 'interview-studio', 'labs'] as $section) {
        Route::get('/'.$section.'/{legacy?}', fn () => redirect()->route('tracks'));
    }
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
});
