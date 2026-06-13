<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Kilogramme', 'symbol' => 'kg', 'type' => 'weight'],
            ['name' => 'Gramme', 'symbol' => 'g', 'type' => 'weight'],
            ['name' => 'Litre', 'symbol' => 'L', 'type' => 'volume'],
            ['name' => 'Millilitre', 'symbol' => 'ml', 'type' => 'volume'],
            ['name' => 'Pièce', 'symbol' => 'pcs', 'type' => 'quantity'],
        ];

        foreach ($items as $item) {
            Unit::updateOrCreate(
                ['symbol' => $item['symbol']],
                $item
            );
        }
    }
}
