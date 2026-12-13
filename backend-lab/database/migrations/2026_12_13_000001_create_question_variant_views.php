<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_variant_views', function (Blueprint $table): void {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_variant_id')->constrained()->cascadeOnDelete();
            $table->dateTime('viewed_at', 6);
            $table->primary(['user_id', 'question_variant_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_variant_views');
    }
};
