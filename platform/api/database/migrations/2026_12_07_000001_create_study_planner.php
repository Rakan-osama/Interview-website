<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('planner_timezone', 64)->nullable();
        });

        Schema::table('practice_attempts', function (Blueprint $table): void {
            $table->timestamp('planner_submitted_at', 6)->nullable();
            $table->timestamp('planner_passed_at', 6)->nullable();
            $table->index(['user_id', 'planner_passed_at'], 'practice_planner_history');
        });

        Schema::create('study_tasks', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUlid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('lesson_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUlid('practice_attempt_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kind', 16);
            $table->string('project_slug')->nullable();
            $table->string('project_step', 96)->nullable();
            $table->string('title', 180);
            $table->date('scheduled_date');
            $table->unsignedInteger('position');
            $table->unsignedInteger('version')->default(1);
            $table->timestamp('completed_at', 6)->nullable();
            $table->timestamps(6);
            $table->index(['user_id', 'scheduled_date', 'position'], 'study_tasks_schedule');
            $table->index(['user_id', 'completed_at'], 'study_tasks_history');
            $table->unique(['user_id', 'project_slug', 'project_step'], 'study_tasks_project_step');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_tasks');
        Schema::table('practice_attempts', function (Blueprint $table): void {
            $table->dropIndex('practice_planner_history');
            $table->dropColumn(['planner_submitted_at', 'planner_passed_at']);
        });
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('planner_timezone'));
    }
};
