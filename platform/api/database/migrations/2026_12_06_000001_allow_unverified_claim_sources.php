<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('concept_claim_source', fn (Blueprint $table) => $table->timestamp('verified_at')->nullable()->change());
    }

    public function down(): void
    {
        if (DB::table('concept_claim_source')->whereNull('verified_at')->exists()) {
            throw new LogicException('Unverified source links must be reviewed before restoring a required verification timestamp.');
        }
        Schema::table('concept_claim_source', fn (Blueprint $table) => $table->timestamp('verified_at')->nullable(false)->change());
    }
};
