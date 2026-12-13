<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('question_profiles', function (Blueprint $table) {
            $table->foreignUlid('lesson_question_id')->primary()->constrained('lesson_questions')->cascadeOnDelete();
            $table->string('family', 150)->index();
            $table->string('variant', 80);
            $table->string('competency', 150)->index();
            $table->string('approach', 40)->index();
            $table->string('review_status', 24)->default('pending');
            $table->json('evidence');
        });
        Schema::table('interview_session_items', function (Blueprint $table) {
            $table->unsignedSmallInteger('choice_index')->nullable();
            $table->boolean('choice_correct')->nullable();
            $table->string('selection_reason')->nullable();
            $table->index('lesson_question_id', 'interview_exposure_lookup');
        });
    }

    public function down(): void
    {
        Schema::table('interview_session_items', function (Blueprint $table) {
            $table->dropIndex('interview_exposure_lookup');
            $table->dropColumn(['choice_index','choice_correct','selection_reason']);
        });
        Schema::dropIfExists('question_profiles');
    }
};
