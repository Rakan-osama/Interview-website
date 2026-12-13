<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('source_key')->nullable()->unique();
            $t->string('timezone')->nullable();
        });

        Schema::create('domains', function (Blueprint $t) {
            $this->ordered($t);
        });
        Schema::create('tracks', function (Blueprint $t) {
            $this->ordered($t, 'domain');
            $t->text('description')->nullable();
        });
        Schema::create('lesson_groups', function (Blueprint $t) {
            $this->ordered($t, 'track');
        });
        Schema::create('lessons', function (Blueprint $t) {
            $this->ordered($t, 'lesson_group');
            $t->string('level')->nullable();
            $t->text('objective')->nullable();
            $t->json('article');
            $t->dateTime('retired_at')->nullable()->index();
            $t->foreignId('successor_id')->nullable()->constrained('lessons')->restrictOnDelete();
        });
        Schema::create('lesson_progress', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('lesson_id')->constrained()->restrictOnDelete();
            $t->dateTime('completed_at')->nullable();
            $t->dateTime('last_opened_at')->nullable();
            $t->unique(['user_id', 'lesson_id']);
            $t->index(['user_id', 'completed_at']);
            $t->index(['user_id', 'last_opened_at']);
            $t->timestamps();
        });

        Schema::create('questions', function (Blueprint $t) {
            $this->ordered($t, 'lesson', false);
            $t->string('type');
            $t->string('difficulty')->nullable();
        });
        Schema::create('question_variants', function (Blueprint $t) {
            $this->identity($t);
            $t->foreignId('question_id')->constrained()->restrictOnDelete();
            $t->longText('prompt');
            $t->longText('answer');
            $t->json('details')->nullable();
        });
        Schema::create('question_options', function (Blueprint $t) {
            $this->identity($t);
            $t->foreignId('question_variant_id')->constrained()->restrictOnDelete();
            $t->string('option_key', 64);
            $t->text('text');
            $t->boolean('is_correct');
            $t->text('rationale');
            $t->unsignedInteger('position');
            $t->unique(['question_variant_id', 'option_key']);
        });
        Schema::create('mcq_attempts', function (Blueprint $t) {
            $this->identity($t);
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('question_variant_id')->constrained()->restrictOnDelete();
            $t->boolean('is_correct');
            $t->dateTime('answered_at');
            $t->index(['user_id', 'answered_at']);
            $t->index(['user_id', 'question_variant_id']);
        });
        $this->pivot('mcq_attempt', 'question_option');
        Schema::create('draft_answers', function (Blueprint $t) {
            $this->identity($t);
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('lesson_id')->constrained()->restrictOnDelete();
            $t->longText('answer')->nullable();
            $t->unique(['user_id', 'lesson_id']);
        });
        Schema::create('legacy_history', function (Blueprint $t) {
            $this->identity($t);
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->string('kind');
            $t->json('payload');
            $t->index(['user_id', 'kind']);
        });

        Schema::create('books', function (Blueprint $t) {
            $this->identity($t);
            $t->string('title');
            $t->string('author');
            $t->string('edition');
            $t->text('publisher_url');
            $t->string('level');
            $t->json('reading_plan');
        });
        Schema::create('skills', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
        });
        $this->pivot('book', 'track');
        $this->pivot('book', 'skill');
        Schema::create('reading_progress', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('book_id')->constrained()->restrictOnDelete();
            $t->string('status');
            $t->unsignedTinyInteger('percent')->default(0);
            $t->unique(['user_id', 'book_id']);
            $t->timestamps();
        });

        Schema::create('notes', function (Blueprint $t) {
            $this->personal($t);
            $t->longText('body');
            $t->json('document')->nullable();
            $t->date('learning_date')->nullable();
            $t->boolean('pinned')->default(false);
            $t->index(['user_id', 'pinned', 'updated_at']);
        });
        Schema::create('tags', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->string('name');
            $t->unique(['user_id', 'name']);
        });
        $this->pivot('note', 'tag');
        Schema::create('tasks', function (Blueprint $t) {
            $this->personal($t);
            $t->text('description')->nullable();
            $t->enum('status', ['todo', 'doing', 'done'])->default('todo');
            $t->unsignedInteger('position');
            $t->string('priority')->default('normal');
            $t->date('due_date')->nullable();
            $t->dateTime('completed_at')->nullable();
            $t->index(['user_id', 'status', 'position']);
        });
    }

    private function identity(Blueprint $t): void
    {
        $t->id();
        $t->string('source_key')->nullable()->unique();
        $t->timestamps();
    }

    private function ordered(Blueprint $t, ?string $parent = null, bool $slug = true): void
    {
        $this->identity($t);
        if ($slug) {
            $t->string('slug')->unique();
        }
        $t->string('title');
        $t->unsignedInteger('position');
        if ($parent) {
            $t->foreignId($parent.'_id')->constrained()->restrictOnDelete();
            $t->index([$parent.'_id', 'position']);
        }
    }

    private function personal(Blueprint $t): void
    {
        $this->identity($t);
        $t->foreignId('user_id')->constrained()->restrictOnDelete();
        $t->string('title');
        foreach (['lesson', 'track', 'book'] as $link) {
            $t->foreignId($link.'_id')->nullable()->constrained()->nullOnDelete();
        }
    }

    private function pivot(string $left, string $right): void
    {
        Schema::create($left.'_'.$right, function (Blueprint $t) use ($left, $right) {
            foreach ([$left, $right] as $key) {
                $t->foreignId($key.'_id')->constrained()->cascadeOnDelete();
            }
            $t->primary([$left.'_id', $right.'_id']);
        });
    }

    public function down(): void
    {
        foreach ([
            'tasks', 'note_tag', 'tags', 'notes', 'reading_progress', 'book_skill',
            'book_track', 'skills', 'books', 'legacy_history', 'draft_answers',
            'mcq_attempt_question_option', 'mcq_attempts', 'question_options',
            'question_variants', 'questions', 'lesson_progress', 'lessons',
            'lesson_groups', 'tracks', 'domains',
        ] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', function (Blueprint $t) {
            $t->dropUnique(['source_key']);
            $t->dropColumn(['source_key', 'timezone']);
        });
    }
};
