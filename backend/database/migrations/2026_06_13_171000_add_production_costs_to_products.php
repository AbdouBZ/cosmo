<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('preparation_cost', 12, 4)->nullable()->after('notes');
            $table->decimal('filling_cost', 12, 4)->nullable()->after('preparation_cost');
            $table->decimal('welding_cost', 12, 4)->nullable()->after('filling_cost');
            $table->decimal('packing_cost', 12, 4)->nullable()->after('welding_cost');
            $table->decimal('energy_cost', 12, 4)->nullable()->after('packing_cost');
            $table->decimal('labor_cost', 12, 4)->nullable()->after('energy_cost');
            $table->decimal('transport_cost', 12, 4)->nullable()->after('labor_cost');
            $table->decimal('other_costs', 12, 4)->nullable()->after('transport_cost');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'preparation_cost', 'filling_cost', 'welding_cost', 'packing_cost',
                'energy_cost', 'labor_cost', 'transport_cost', 'other_costs',
            ]);
        });
    }
};
