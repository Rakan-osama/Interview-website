<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('lesson_questions', 'learning_section_key')) {
            Schema::table('lesson_questions', function (Blueprint $table): void {
                $table->string('learning_section_key', 64)->nullable()->after('context');
            });
        }
        if (! $this->hasIndex('lesson_questions_lesson_id_index')) {
            Schema::table('lesson_questions', fn (Blueprint $table) => $table->index('lesson_id'));
        }
        if ($this->hasIndex('lesson_questions_lesson_id_slug_unique')) {
            Schema::table('lesson_questions', fn (Blueprint $table) => $table->dropUnique(['lesson_id', 'slug']));
        }
        if ($this->hasIndex('lesson_questions_lesson_id_position_unique')) {
            Schema::table('lesson_questions', fn (Blueprint $table) => $table->dropUnique(['lesson_id', 'position']));
        }
        if (! $this->hasIndex('lesson_questions_lesson_id_version_slug_unique')) {
            Schema::table('lesson_questions', fn (Blueprint $table) => $table->unique(['lesson_id', 'version', 'slug']));
        }
        if (! $this->hasIndex('lesson_questions_lesson_id_version_position_unique')) {
            Schema::table('lesson_questions', fn (Blueprint $table) => $table->unique(['lesson_id', 'version', 'position']));
        }
    }

    public function down(): void
    {
        if ($this->hasIndex('lesson_questions_lesson_id_version_slug_unique')) {
            Schema::table('lesson_questions', fn (Blueprint $table) => $table->dropUnique(['lesson_id', 'version', 'slug']));
        }
        if ($this->hasIndex('lesson_questions_lesson_id_version_position_unique')) {
            Schema::table('lesson_questions', fn (Blueprint $table) => $table->dropUnique(['lesson_id', 'version', 'position']));
        }
        if (! $this->hasIndex('lesson_questions_lesson_id_slug_unique')) {
            Schema::table('lesson_questions', fn (Blueprint $table) => $table->unique(['lesson_id', 'slug']));
        }
        if (! $this->hasIndex('lesson_questions_lesson_id_position_unique')) {
            Schema::table('lesson_questions', fn (Blueprint $table) => $table->unique(['lesson_id', 'position']));
        }
        if (Schema::hasColumn('lesson_questions', 'learning_section_key')) {
            Schema::table('lesson_questions', fn (Blueprint $table) => $table->dropColumn('learning_section_key'));
        }
    }

    private function hasIndex(string $name): bool
    {
        return collect(Schema::getIndexes('lesson_questions'))->contains(
            fn (array $index): bool => ($index['name'] ?? null) === $name,
        );
    }
};
