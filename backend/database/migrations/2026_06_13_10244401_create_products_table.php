<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->enum('category', [
                'shampoing', 'eau_cologne', 'lait', 'savon',
                'talc', 'coffret', 'huile', 'autre'
            ]);
            $table->integer('volume_ml')->nullable();
            $table->integer('units_per_carton');
            $table->decimal('selling_price_retail', 12, 4)->nullable();
            $table->decimal('selling_price_wholesale', 12, 4)->nullable();
            $table->decimal('selling_price_carton', 12, 4)->nullable();
            $table->decimal('overhead_rate', 5, 4)->default(0.0450);
            $table->integer('stock_qty')->default(0);
            $table->integer('stock_alert_threshold')->default(0);
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
