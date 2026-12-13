<?php

use App\Http\Controllers\AdminLessonController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AttemptController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompetencyController;
use App\Http\Controllers\ContentReviewController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\DraftAnswerController;
use App\Http\Controllers\LearningNoteController;
use App\Http\Controllers\LegacyProgressController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\PracticeController;
use App\Http\Controllers\SystemHealthController;
use App\Http\Controllers\StudyPlannerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', SystemHealthController::class)->middleware('throttle:60,1');
    Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:3,1');
    Route::post('/auth/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:3,1');
    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/labs', [LabController::class, 'index']);
        Route::post('/labs/{slug}/runs', [LabController::class, 'save'])->middleware('throttle:20,1,lab-run:');
        Route::get('/questions', [InterviewController::class, 'index']);
        Route::put('/questions/{question}/bookmark', [InterviewController::class, 'bookmark']);
        Route::post('/interviews', [InterviewController::class, 'start'])->middleware('throttle:20,1,interview-start:');
        Route::get('/interviews/{session}', [InterviewController::class, 'show']);
        Route::put('/interviews/{session}/items/{item}', [InterviewController::class, 'transition'])->middleware('throttle:120,1,interview-response:');
        Route::get('/tracks', [CurriculumController::class, 'tracks']);
        Route::get('/competencies', [CompetencyController::class, 'index']);
        Route::get('/competencies/{slug}', [CompetencyController::class, 'show']);
        Route::get('/tracks/{track}', [CurriculumController::class, 'track']);
        Route::get('/tracks/{trackSlug}/lessons/{lessonSlug}', [CurriculumController::class, 'lessonBySlug']);
        Route::get('/lessons/{lesson}', [CurriculumController::class, 'lesson']);
        Route::get('/legacy/resolve', [CurriculumController::class, 'legacy']);
        Route::get('/concepts', [LibraryController::class, 'concepts']);
        Route::get('/concepts/{slug}', [LibraryController::class, 'concept']);
        Route::get('/guides', [LibraryController::class, 'guides']);
        Route::get('/guides/{slug}', [LibraryController::class, 'guide']);
        Route::get('/resources', [LibraryController::class, 'resources']);
        Route::get('/projects', [LibraryController::class, 'projects']);
        Route::get('/projects/{slug}', [LibraryController::class, 'project']);
        Route::get('/me', fn (Request $request) => ['data' => $request->user()]);
        Route::get('/me/dashboard', [ProgressController::class, 'dashboard']);
        Route::get('/me/notes', [LearningNoteController::class, 'index']);
        Route::get('/me/notes/custom-lessons', [LearningNoteController::class, 'customLessons']);
        Route::post('/me/notes/custom-lessons', [LearningNoteController::class, 'createCustomLesson']);
        Route::get('/me/notes/{note}', [LearningNoteController::class, 'show'])->whereUuid('note');
        Route::put('/me/notes/{note}', [LearningNoteController::class, 'save'])->whereUuid('note')->middleware('throttle:120,1');
        Route::delete('/me/notes/{note}', [LearningNoteController::class, 'destroy'])->whereUuid('note');
        Route::get('/me/planner', [StudyPlannerController::class, 'show']);
        Route::post('/me/planner/tasks', [StudyPlannerController::class, 'store']);
        Route::post('/me/planner/tasks/move-overdue', [StudyPlannerController::class, 'moveOverdue']);
        Route::patch('/me/planner/tasks/{task}', [StudyPlannerController::class, 'update'])->whereUuid('task');
        Route::delete('/me/planner/tasks/{task}', [StudyPlannerController::class, 'destroy'])->whereUuid('task');
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/email/verification-notification', function (Request $request) {
            if (! $request->user()->hasVerifiedEmail()) {
                $request->user()->sendEmailVerificationNotification();
            }

            return response()->json([], 202);
        })->middleware('throttle:3,1');
        Route::get('/email/verify/{id}/{hash}', function (Request $request) {
            abort_unless(hash_equals((string) $request->route('id'), (string) $request->user()->getKey()), 403);
            if (! $request->user()->hasVerifiedEmail()) {
                $request->user()->markEmailAsVerified();
            }

            return redirect('/dashboard?verified=1');
        })->middleware('signed')->name('verification.verify');
        Route::post('/lessons/{lesson}/attempts', [AttemptController::class, 'store'])->middleware('throttle:20,1');
        Route::get('/lessons/{lesson}/questions', [PracticeController::class, 'questions']);
        Route::post('/lessons/{lesson}/practice-attempts', [PracticeController::class, 'start'])->middleware('throttle:30,1');
        Route::get('/practice-attempts/{attempt}', [PracticeController::class, 'attempt']);
        Route::put('/practice-attempts/{attempt}/responses/{question}', [PracticeController::class, 'respond'])->middleware('throttle:120,1');
        Route::post('/practice-attempts/{attempt}/complete', [PracticeController::class, 'complete'])->middleware('throttle:30,1');
        Route::get('/lessons/{lesson}/answers', [PracticeController::class, 'answers']);
        Route::put('/lessons/{lesson}/draft', [DraftAnswerController::class, 'update'])->middleware('throttle:120,1');
        Route::get('/attempts/{attempt}', [AssessmentController::class, 'show'])->middleware('throttle:60,1');
        Route::put('/admin/lessons/{lesson}', [AdminLessonController::class, 'update'])->middleware('throttle:60,1');
        Route::get('/admin/content-audit', [ContentReviewController::class, 'audit'])->middleware('throttle:30,1');
        Route::put('/admin/content/{type}/{id}/review', [ContentReviewController::class, 'update'])->middleware('throttle:60,1');
        Route::post('/legacy-progress/import', [LegacyProgressController::class, 'import'])->middleware('throttle:5,1');
    });
});
