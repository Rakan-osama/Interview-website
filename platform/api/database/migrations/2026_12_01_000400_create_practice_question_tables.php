<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_questions', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('lesson_id')->constrained()->cascadeOnDelete();
            $table->string('slug');
            $table->string('type', 32);
            $table->string('difficulty', 24);
            $table->string('title');
            $table->longText('prompt');
            $table->longText('context')->nullable();
            $table->json('artifact')->nullable();
            $table->json('answer');
            $table->boolean('is_required')->default(true);
            $table->unsignedSmallInteger('weight')->default(1);
            $table->unsignedInteger('position');
            $table->unsignedBigInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['lesson_id', 'slug']);
            $table->unique(['lesson_id', 'position']);
        });

        Schema::create('question_options', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('lesson_question_id')->constrained()->cascadeOnDelete();
            $table->string('option_key', 8);
            $table->text('text');
            $table->boolean('is_correct');
            $table->text('rationale');
            $table->unsignedInteger('position');
            $table->timestamps();
            $table->unique(['lesson_question_id', 'option_key']);
        });

        Schema::create('question_rubric_criteria', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('lesson_question_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->text('description');
            $table->json('evidence_terms');
            $table->unsignedSmallInteger('weight');
            $table->unsignedInteger('position');
            $table->timestamps();
        });

        Schema::create('practice_attempts', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('lesson_id')->constrained()->cascadeOnDelete();
            $table->string('status', 24)->default('in_progress')->index();
            $table->unsignedSmallInteger('score')->nullable();
            $table->unsignedBigInteger('question_set_version')->default(1);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'lesson_id', 'created_at']);
        });

        Schema::create('question_responses', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('practice_attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('lesson_question_id')->constrained()->cascadeOnDelete();
            $table->json('response');
            $table->unsignedSmallInteger('score')->nullable();
            $table->json('feedback')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->unique(['practice_attempt_id', 'lesson_question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_responses');
        Schema::dropIfExists('practice_attempts');
        Schema::dropIfExists('question_rubric_criteria');
        Schema::dropIfExists('question_options');
        Schema::dropIfExists('lesson_questions');
    }
};
