<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE stock_movements DROP CONSTRAINT IF EXISTS stock_movements_movement_type_check');
        DB::statement("ALTER TABLE stock_movements ADD CONSTRAINT stock_movements_movement_type_check CHECK (movement_type::text = ANY (ARRAY['purchase'::text, 'production_use'::text, 'production_output'::text, 'sale'::text, 'adjustment'::text, 'waste'::text, 'return'::text, 'production_reservation'::text, 'production_cancellation'::text]))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE stock_movements DROP CONSTRAINT IF EXISTS stock_movements_movement_type_check');
        DB::statement("ALTER TABLE stock_movements ADD CONSTRAINT stock_movements_movement_type_check CHECK (movement_type::text = ANY (ARRAY['purchase'::text, 'production_use'::text, 'production_output'::text, 'sale'::text, 'adjustment'::text, 'waste'::text, 'return'::text]))");
    }
};
