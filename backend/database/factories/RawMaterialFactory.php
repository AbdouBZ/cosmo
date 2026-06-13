<?php

namespace Database\Factories;

use App\Models\RawMaterial;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class RawMaterialFactory extends Factory
{
    protected $model = RawMaterial::class;

    public function definition(): array
    {
        return [
            'name' => fake()->word() . ' ' . fake()->randomElement(['KG', 'L', 'Extra', 'Pure']),
            'unit' => fake()->randomElement(['kg', 'L', 'g']),
            'price_per_kg' => fake()->randomFloat(4, 5, 5000),
            'supplier_id' => Supplier::factory(),
            'stock_qty' => fake()->randomFloat(3, 0, 1000),
            'stock_alert_threshold' => fake()->randomFloat(3, 10, 100),
            'is_active' => true,
        ];
    }
}
