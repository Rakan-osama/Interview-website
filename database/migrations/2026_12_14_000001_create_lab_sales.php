<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_sales', function (Blueprint $table) {
            $table->unsignedInteger('id')->primary();
            $table->unsignedInteger('store_id')->index();
            $table->unsignedInteger('cents')->nullable();
        });
        DB::table('lab_sales')->insert(require database_path('content/lab-sales.php'));
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_sales');
    }
};
