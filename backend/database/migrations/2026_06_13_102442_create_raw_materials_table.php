<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('raw_materials', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->enum('unit', ['kg', 'L', 'g'])->default('kg');
            $table->decimal('price_per_kg', 12, 4);
            $table->foreignUuid('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('stock_qty', 12, 3)->default(0);
            $table->decimal('stock_alert_threshold', 12, 3)->default(0);
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('raw_materials');
    }
};
