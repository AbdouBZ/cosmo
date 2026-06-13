<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductCost;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductCostFactory extends Factory
{
    protected $model = ProductCost::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'computed_at' => fake()->dateTimeThisYear(),
            'raw_material_cost' => fake()->randomFloat(4, 10, 500),
            'overhead_rate' => 0.045,
            'overhead_amount' => fake()->randomFloat(4, 1, 50),
            'packaging_cost' => fake()->randomFloat(4, 5, 100),
            'labor_cost' => fake()->randomFloat(4, 1, 20),
            'energy_cost' => fake()->randomFloat(4, 1, 10),
            'transport_cost' => fake()->randomFloat(4, 1, 10),
            'other_costs' => fake()->randomFloat(4, 0, 10),
            'total_cost' => fake()->randomFloat(4, 20, 700),
            'trigger' => 'manual',
        ];
    }
}
