<?php

namespace Database\Factories;

use App\Models\PackagingMaterial;
use Illuminate\Database\Eloquent\Factories\Factory;

class PackagingMaterialFactory extends Factory
{
    protected $model = PackagingMaterial::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'type' => fake()->randomElement(['bottle', 'cap', 'box', 'label', 'bag', 'carton_box', 'accessory']),
            'unit_price' => fake()->randomFloat(4, 1, 200),
            'carton_qty' => fake()->numberBetween(10, 500),
            'stock_qty' => fake()->numberBetween(0, 5000),
            'stock_alert_threshold' => fake()->numberBetween(10, 200),
            'is_active' => true,
        ];
    }
}
