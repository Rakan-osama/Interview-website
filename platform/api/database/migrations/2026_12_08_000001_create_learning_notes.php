<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('note_custom_lessons', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUlid('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 180);
            $table->index(['user_id', 'title']);
        });

        Schema::create('learning_notes', function (Blueprint $table): void {
            $table->uuid('id');
            $table->foreignUlid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('lesson_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('custom_lesson_id')->nullable()->constrained('note_custom_lessons')->nullOnDelete();
            $table->string('title', 180)->nullable();
            $table->date('learning_date');
            $table->json('document');
            $table->string('preview', 160);
            $table->unsignedInteger('version');
            $table->uuid('last_save_id');
            $table->timestamps(6);
            $table->primary(['user_id', 'id']);
            $table->index(['user_id', 'learning_date', 'updated_at', 'id'], 'learning_notes_recent');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_notes');
        Schema::dropIfExists('note_custom_lessons');
    }
};
