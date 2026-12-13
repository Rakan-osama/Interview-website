<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('interview_session_items', function (Blueprint $t) {
            $t->text('follow_response')->nullable();
            $t->boolean('critical_mistake')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('interview_session_items', function (Blueprint $t) {
            $t->dropColumn(['follow_response', 'critical_mistake']);
        });
    }
};
