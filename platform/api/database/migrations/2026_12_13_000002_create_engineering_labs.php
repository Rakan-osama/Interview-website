<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_definitions', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('slug');
            $t->unsignedInteger('version');
            $t->json('definition');
            $t->char('source_hash', 64);
            $t->unique(['slug','version']);
        });
        Schema::create('lab_runs', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('user_id')->constrained()->cascadeOnDelete();
            $t->foreignUlid('lab_definition_id')->constrained()->restrictOnDelete();
            $t->text('evidence');
            $t->timestamp('created_at');
            $t->index(['user_id','created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_runs');
        Schema::dropIfExists('lab_definitions');
    }
};
