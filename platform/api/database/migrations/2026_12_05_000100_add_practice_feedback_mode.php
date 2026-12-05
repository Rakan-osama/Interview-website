<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('practice_attempts', fn (Blueprint $table) => $table->string('feedback_mode', 16)->nullable());
    }

    public function down(): void
    {
        Schema::table('practice_attempts', fn (Blueprint $table) => $table->dropColumn('feedback_mode'));
    }
};
