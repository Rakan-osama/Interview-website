<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('suggested_lesson_id')->nullable()->constrained('lessons')->restrictOnDelete();
            $table->unique(['user_id', 'suggested_lesson_id'], 'tasks_owner_suggested_lesson_unique');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropUnique('tasks_owner_suggested_lesson_unique');
            $table->dropConstrainedForeignId('suggested_lesson_id');
        });
    }
};
