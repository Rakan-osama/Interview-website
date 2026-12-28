<?php

use App\Http\Controllers\SessionController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroupPracticeController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/register', 'account', ['mode'=>'register'])->name('register');
    Route::post('/register', [AccountController::class, 'register'])->middleware('throttle:5,1,register');
    Route::view('/forgot-password', 'account', ['mode'=>'forgot'])->name('password.request');
    Route::post('/forgot-password', [AccountController::class, 'forgot'])->middleware('throttle:5,1,forgot')->name('password.email');
    Route::view('/reset-password/{token}', 'account', ['mode'=>'reset'])->name('password.reset');
    Route::post('/reset-password', [AccountController::class, 'reset'])->middleware('throttle:5,1,reset')->name('password.update');
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/search', \App\Http\Controllers\SearchController::class)->name('search');
    Route::get('/tracks/labs/fintech/{lesson}/{sample}', function (int $lesson, int $sample, \App\Services\FintechLab $lab) {
        $case = $lab::CASES[$lesson]['samples'][$sample] ?? null;
        abort_unless($case, 404);
        $value = $lab->run($lesson, $sample);

        return response()->json(['result'=>$value, 'expected'=>$case[2]]);
    })->whereNumber(['lesson','sample'])->middleware('throttle:60,1')->name('fintech.lab');
    Route::get('/tracks/labs', [LabController::class, 'show'])->name('labs');
    Route::post('/tracks/labs', [LabController::class, 'run'])->middleware('throttle:30,1,labs');
    Route::get('/tracks/interview', [InterviewController::class, 'index'])->name('interview');
    Route::post('/tracks/interview', [InterviewController::class, 'start']);
    Route::put('/tracks/interview/bookmarks/{variant}', [InterviewController::class, 'bookmark'])->name('interview.bookmark');
    Route::post('/tracks/interview/finish', [InterviewController::class, 'finish'])->name('interview.finish');
    Route::post('/tracks/interview/next', [InterviewController::class, 'next'])->name('interview.next');
    Route::view('/profile', 'profile')->name('profile');
    Route::patch('/profile', [AccountController::class, 'update'])->middleware('throttle:5,1,profile');
    Route::put('/profile/password', [AccountController::class, 'changePassword'])->middleware('throttle:5,1,change');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::put('/daily-goal', [DashboardController::class, 'goal'])->name('dashboard.goal');
    Route::get('/tracks', [LearningController::class, 'index'])->name('tracks');
    Route::prefix('/tracks/{track:slug}')->scopeBindings()->controller(LearningController::class)->group(function () {
        Route::get('/', 'show')->name('tracks.show');
        Route::get('/groups/{group:slug}/review', 'review')->name('groups.review');
        Route::get('/lessons/{lesson:slug}', 'lesson')->name('lessons.show');
        Route::get('/lessons/{lesson:slug}/notes/create', [NoteController::class, 'createForLesson'])->name('lessons.notes.create');
        Route::post('/lessons/{lesson:slug}/notes', [NoteController::class, 'storeForLesson'])->name('lessons.note');
        Route::put('/lessons/{lesson:slug}/completion', 'completion')->name('lessons.completion');
        Route::put('/lessons/{lesson:slug}/bookmark', 'bookmark')->name('lessons.bookmark');
    });
    Route::prefix('/tracks/{track:slug}/lessons/{lesson:slug}/practice')
        ->scopeBindings()->controller(QuestionController::class)->group(function () {
            Route::get('/', 'index')->name('practice.index');
            Route::get('/sheet', [\App\Http\Controllers\InlinePracticeController::class, 'index'])->name('practice.sheet');
            Route::post('/views', [\App\Http\Controllers\InlinePracticeController::class, 'views'])->name('practice.views');
            Route::post('/respond/{variant?}', [\App\Http\Controllers\InlinePracticeController::class, 'respond'])->name('practice.respond');
            Route::get('/{variant}', 'show')->name('practice.show');
            Route::post('/{variant}/attempts', 'storeAttempt')->name('practice.attempt');
            Route::put('/{variant}/draft', 'saveDraft')->name('practice.draft');
        });
    Route::get('/tracks/{track:slug}/groups/{group:slug}/review/next', [GroupPracticeController::class, 'next'])
        ->scopeBindings()->name('groups.practice.next');
    Route::prefix('notes/library')->controller(\App\Http\Controllers\LibraryController::class)->group(function(){
        Route::post('preferences','preferences');
        Route::put('study/{note}','restoreStudy')->whereNumber('note');
        Route::get('collections/{id}/impact','impact')->whereNumber('id');
        Route::post('{resource}','manage')->whereIn('resource',['collections','tags','smart','notes']);
    });
    Route::prefix('notes')->controller(\App\Http\Controllers\NoteWorkspaceController::class)->group(function(){
        Route::post('collections','collection');
        Route::post('tags/{tag}/color','color')->whereNumber('tag');
        Route::get('lookup','lookup');
        Route::get('lesson/{id}','lesson')->whereNumber('id');
        Route::post('draft','write');
        Route::post('import','import');
        Route::prefix('{note}')->whereNumber('note')->group(function(){
            Route::post('duplicate','duplicate');
            Route::get('reviews','reviews');
            Route::put('reviews/{block}','mark')->whereUuid('block');
            Route::put('document','write');
            Route::get('history','history');
            Route::get('history/{revision}','version')->whereNumber('revision');
            Route::get('original','original');
            Route::post('files','upload')->middleware('throttle:60,1');
            Route::get('files/{file}','download')->whereUuid('file');
        });
    });
    Route::get('/notes', [NoteController::class, 'index'])->name('notes');
    Route::get('/notes/review', [NoteController::class,'index'])->name('notes.review');
    Route::get('/notes/create', [NoteController::class, 'create'])->name('notes.create');
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::post('/notes/preview', [NoteController::class, 'preview'])->name('notes.preview');
    Route::get('/notes/{note}', [NoteController::class, 'show'])->whereNumber('note')->name('notes.show');
    Route::get('/notes/{note}/edit', [NoteController::class, 'edit'])->whereNumber('note')->name('notes.edit');
    Route::put('/notes/{note}', [NoteController::class, 'update'])->whereNumber('note')->name('notes.update');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->whereNumber('note')->name('notes.destroy');
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::post('/tasks/suggestion', [TaskController::class, 'confirmSuggestion'])->name('tasks.suggestion.confirm');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->whereNumber('task')->name('tasks.edit');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'move'])->whereNumber('task')->name('tasks.move');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->whereNumber('task')->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->whereNumber('task')->name('tasks.destroy');
    Route::get('/books', [BookController::class, 'index'])->name('books');
    Route::get('/books/{book}', [BookController::class, 'show'])->whereNumber('book')->name('books.show');
    Route::put('/books/{book}/progress', [BookController::class, 'saveProgress'])->whereNumber('book')->name('books.progress');
    Route::put('/books/{book}/plan', [BookController::class, 'savePlan'])->whereNumber('book')->name('books.plan');
    Route::get('/books/{book}/notes/create', [NoteController::class, 'createForBook'])->whereNumber('book')->name('books.notes.create');
    Route::get('/books/{book}/tasks/create', [TaskController::class, 'createForBook'])->whereNumber('book')->name('books.tasks.create');
    Route::redirect('/dashboard', '/');
    Route::redirect('/progress', '/');
    Route::redirect('/planner', '/tasks');
    Route::redirect('/resources', '/books');
    foreach (['concepts', 'guides', 'projects', 'competencies', 'questions', 'interview-studio', 'labs'] as $section) {
        Route::get('/'.$section.'/{legacy?}', fn () => redirect()->route('tracks'));
    }
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
});
