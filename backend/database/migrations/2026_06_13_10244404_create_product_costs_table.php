<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_costs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('product_id')->constrained()->cascadeOnDelete();
            $table->timestamp('computed_at');
            $table->decimal('raw_material_cost', 12, 4);
            $table->decimal('overhead_rate', 5, 4);
            $table->decimal('overhead_amount', 12, 4);
            $table->decimal('packaging_cost', 12, 4);
            $table->decimal('labor_cost', 12, 4)->default(0);
            $table->decimal('energy_cost', 12, 4)->default(0);
            $table->decimal('transport_cost', 12, 4)->default(0);
            $table->decimal('other_costs', 12, 4)->default(0);
            $table->decimal('total_cost', 12, 4);
            $table->decimal('margin_retail_pct', 7, 4)->nullable();
            $table->decimal('margin_wholesale_pct', 7, 4)->nullable();
            $table->decimal('margin_carton_pct', 7, 4)->nullable();
            $table->decimal('selling_price_retail_snapshot', 12, 4)->nullable();
            $table->decimal('selling_price_wholesale_snapshot', 12, 4)->nullable();
            $table->decimal('selling_price_carton_snapshot', 12, 4)->nullable();
            $table->string('trigger')->default('manual');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_costs');
    }
};
