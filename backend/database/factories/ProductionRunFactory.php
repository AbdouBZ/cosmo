<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductionRunFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'lot_number' => 'LOT-' . now()->format('Ymd') . '-' . strtoupper(fake()->bothify('??##')),
            'batch_kg' => fake()->randomFloat(3, 10, 500),
            'production_date' => fake()->date(),
            'status' => fake()->randomElement(['planned', 'in_progress', 'completed', 'cancelled']),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
