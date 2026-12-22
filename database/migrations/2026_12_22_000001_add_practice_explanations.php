<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['draft_answers', 'question_variant_drafts'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->longText('explanation')->nullable();
                $table->longText('submitted_explanation')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['draft_answers', 'question_variant_drafts'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn(['explanation', 'submitted_explanation']));
        }
    }
};
