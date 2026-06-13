<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_packaging_configs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('product_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('packaging_material_id')->constrained('packaging_materials')->restrictOnDelete();
            $table->enum('role', [
                'primary_container', 'cap', 'label', 'box',
                'carton', 'accessory', 'other'
            ]);
            $table->decimal('quantity', 8, 4)->default(1.0000);
            $table->decimal('cost_per_unit', 12, 6)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_packaging_configs');
    }
};
