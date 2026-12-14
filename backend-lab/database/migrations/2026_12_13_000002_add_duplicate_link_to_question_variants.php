<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('question_variants', function (Blueprint $table): void {
            $table->foreignId('duplicate_of_variant_id')->nullable()->constrained('question_variants')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('question_variants', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('duplicate_of_variant_id');
        });
    }
};
