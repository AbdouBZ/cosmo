<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('batch_weight_kg', 10, 3)->default(100);
            $table->decimal('unit_weight_g', 8, 2)->nullable();
            $table->integer('units_per_batch')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['batch_weight_kg', 'unit_weight_g', 'units_per_batch']);
        });
    }
};
