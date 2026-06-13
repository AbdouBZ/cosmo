<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'category' => fake()->randomElement(['shampoing', 'eau_cologne', 'lait', 'savon', 'talc', 'coffret', 'huile']),
            'volume_ml' => fake()->randomElement([185, 280, 780, 1000]),
            'units_per_carton' => fake()->randomElement([12, 24, 48]),
            'selling_price_retail' => fake()->randomFloat(4, 50, 2000),
            'overhead_rate' => 0.045,
            'is_active' => true,
            'batch_weight_kg' => 100,
            'unit_weight_g' => 280,
            'units_per_batch' => null,
        ];
    }

}
