<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('raw_material_price_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('raw_material_id')->constrained()->cascadeOnDelete();
            $table->decimal('old_price', 12, 4);
            $table->decimal('new_price', 12, 4);
            $table->timestamp('price_change_date');
            $table->string('source')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('raw_material_price_histories');
    }
};
