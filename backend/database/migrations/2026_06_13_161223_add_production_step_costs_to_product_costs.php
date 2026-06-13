<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_costs', function (Blueprint $table) {
            $table->decimal('preparation_cost', 12, 4)->default(0)->after('packaging_cost');
            $table->decimal('filling_cost', 12, 4)->default(0)->after('preparation_cost');
            $table->decimal('welding_cost', 12, 4)->default(0)->after('filling_cost');
            $table->decimal('packing_cost', 12, 4)->default(0)->after('welding_cost');
        });
    }

    public function down(): void
    {
        Schema::table('product_costs', function (Blueprint $table) {
            $table->dropColumn(['preparation_cost', 'filling_cost', 'welding_cost', 'packing_cost']);
        });
    }
};
