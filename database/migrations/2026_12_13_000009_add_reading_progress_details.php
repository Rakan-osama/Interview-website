<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reading_progress', function (Blueprint $table) {
            $table->unsignedSmallInteger('page')->default(0);
            $table->unsignedSmallInteger('chapter')->nullable();
            $table->date('started_on')->nullable();
            $table->date('completed_on')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reading_progress', function (Blueprint $table) {
            $table->dropColumn(['page', 'chapter', 'started_on', 'completed_on']);
        });
    }
};
