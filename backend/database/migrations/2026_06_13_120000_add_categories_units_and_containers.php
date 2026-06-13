<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignUuid('category_id')->nullable()->constrained('categories')->nullOnDelete()->after('category');
        });

        Schema::create('units', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('symbol', 10);
            $table->enum('type', ['weight', 'volume', 'quantity'])->default('quantity');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('raw_materials', function (Blueprint $table) {
            $table->foreignUuid('unit_id')->nullable()->constrained('units')->nullOnDelete()->after('unit');
        });

        Schema::table('packaging_materials', function (Blueprint $table) {
            $table->integer('units_per_container')->nullable()->after('unit_price');
        });
    }

    public function down(): void
    {
        Schema::table('raw_materials', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropColumn('unit_id');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
        Schema::table('packaging_materials', function (Blueprint $table) {
            $table->dropColumn('units_per_container');
        });
        Schema::dropIfExists('units');
        Schema::dropIfExists('categories');
    }
};
