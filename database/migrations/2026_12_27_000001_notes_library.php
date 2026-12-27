<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('note_collections', function (Blueprint $t) {
            $t->foreignId('parent_id')->nullable()->constrained('note_collections')->restrictOnDelete();
            $t->string('icon', 32)->default('folder');
            $t->string('color', 7)->default('#6835cb');
            $t->unsignedInteger('position')->default(0);
            $t->index(['user_id', 'parent_id', 'position'], 'collection_tree');
        });
        // Add the replacement owner index before dropping the unique key backing the FK.
        Schema::table('note_collections', fn(Blueprint $t) => $t->dropUnique(['user_id', 'name']));
        Schema::table(
            'note_collections',
            fn(Blueprint $t) => $t->unique(['user_id', 'parent_id', 'name'], 'collection_siblings'),
        );
        Schema::table('notes', function (Blueprint $t) {
            $t->unsignedInteger('position')->default(0);
            $t->timestamp('last_viewed_at')->nullable();
            $t->string('review_status', 16)->default('new');
            $t->boolean('manual_review')->default(false);
            $t->timestamp('last_reviewed_at')->nullable();
            $t->date('next_review_date')->nullable();
            $t->index(['user_id', 'collection_id', 'position'], 'library_order');
            $t->index(['user_id', 'review_status', 'next_review_date'], 'library_review');
            $t->index(['user_id', 'last_viewed_at'], 'library_views');
        });
        foreach (
            ['note_content_types' => 'type', 'note_languages' => 'language', 'note_lesson' => 'lesson_id']
            as $name => $key
        ) {
            Schema::create($name, function (Blueprint $t) use ($key) {
                $t->foreignId('note_id')->constrained()->cascadeOnDelete();
                if ($key === 'lesson_id') {
                    $t->foreignId($key)->constrained()->cascadeOnDelete();
                } else {
                    $t->string($key, 48);
                }
                $t->primary(['note_id', $key]);
                $t->index([$key, 'note_id']);
            });
        }
        Schema::create('note_preferences', function (Blueprint $t) {
            $t->foreignId('user_id')->primary()->constrained()->cascadeOnDelete();
            $t->json('settings');
        });
        Schema::create('note_saved_filters', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('name', 80);
            $t->json('filters');
            $t->unique(['user_id', 'name']);
        });
        Schema::create('note_review_history', function (Blueprint $t) {
            $t->id();
            $t->foreignId('note_id')->constrained()->cascadeOnDelete();
            $t->string('status', 16);
            $t->uuid('block_id')->nullable();
            $t->timestamp('created_at');
            $t->index(['note_id', 'created_at']);
        });
    }
    public function down(): void
    {
        throw new LogicException('Use the verified recovery checkpoint to preserve folder and study data.');
    }
};
