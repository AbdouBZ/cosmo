<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packaging_materials', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->enum('type', ['bottle', 'cap', 'box', 'label', 'bag', 'carton_box', 'accessory', 'other']);
            $table->integer('volume_ml')->nullable();
            $table->decimal('unit_price', 12, 4);
            $table->decimal('unit_price_ikhlas', 12, 4)->nullable();
            $table->integer('carton_qty')->default(1);
            $table->decimal('carton_price', 12, 4)->nullable();
            $table->decimal('carton_price_ikhlas', 12, 4)->nullable();
            $table->string('dimensions')->nullable();
            $table->integer('stock_qty')->default(0);
            $table->integer('stock_alert_threshold')->default(0);
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packaging_materials');
    }
};
