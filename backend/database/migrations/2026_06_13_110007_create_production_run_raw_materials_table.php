<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_run_raw_materials', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('production_run_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('raw_material_id')->constrained()->restrictOnDelete();
            $table->decimal('planned_quantity_kg', 12, 4);
            $table->decimal('actual_quantity_kg', 12, 4)->nullable();
            $table->decimal('unit_cost_at_planning', 12, 4)->nullable();
            $table->decimal('unit_cost_at_execution', 12, 4)->nullable();
            $table->timestamps();

            $table->unique(['production_run_id', 'raw_material_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_run_raw_materials');
    }
};
