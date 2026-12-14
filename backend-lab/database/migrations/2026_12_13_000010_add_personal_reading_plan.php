<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reading_progress', function (Blueprint $table) {
            $table->string('status')->nullable()->change();
            $table->text('personal_plan')->nullable();
        });
    }

    public function down(): void
    {
        DB::table('reading_progress')->whereNull('status')->update(['status' => 'want_to_read']);
        Schema::table('reading_progress', function (Blueprint $table) {
            $table->string('status')->nullable(false)->change();
            $table->dropColumn('personal_plan');
        });
    }
};
