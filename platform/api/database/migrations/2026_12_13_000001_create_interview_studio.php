<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_sessions', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('user_id')->constrained()->cascadeOnDelete();
            $t->json('filters');
            $t->timestamp('started_at');
            $t->timestamp('deadline')->nullable();
            $t->timestamp('ended_at')->nullable();
            $t->index(['user_id', 'ended_at']);
        });
        Schema::create('interview_session_items', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('session_id')->constrained('interview_sessions')->cascadeOnDelete();
            $t->foreignUlid('lesson_question_id')->constrained()->restrictOnDelete();
            $t->unsignedSmallInteger('ordinal');
            $t->string('status')->default('unanswered');
            $t->text('response')->nullable();
            $t->unsignedTinyInteger('confidence')->nullable();
            $t->timestamp('revealed_at')->nullable();
            $t->json('review')->nullable();
            $t->unique(['session_id','ordinal']);
        });
        Schema::create('question_bookmarks', function (Blueprint $t) {
            $t->foreignUlid('user_id')->constrained()->cascadeOnDelete();
            $t->foreignUlid('lesson_question_id')->constrained()->cascadeOnDelete();
            $t->primary(['user_id','lesson_question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_bookmarks');
        Schema::dropIfExists('interview_session_items');
        Schema::dropIfExists('interview_sessions');
    }
};
