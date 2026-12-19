<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['draft_answers', 'question_variant_drafts'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->longText('submitted_answer')->nullable();
                $t->timestamp('submitted_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['draft_answers', 'question_variant_drafts'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn(['submitted_answer','submitted_at']));
        }
    }
};
