<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->unsignedSmallInteger('daily_goal')->nullable());
        Schema::create('question_bookmarks', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_variant_id')->constrained()->cascadeOnDelete();
            $table->primary(['user_id', 'question_variant_id']);
        });
        Schema::create('interview_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_variant_id')->constrained()->cascadeOnDelete();
            $table->uuid('round_id');
            $table->string('outcome', 12);
            $table->dateTime('recorded_at');
            $table->unique(['user_id', 'round_id', 'question_variant_id']);
            $table->index(['user_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_results');
        Schema::dropIfExists('question_bookmarks');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('daily_goal'));
    }
};
