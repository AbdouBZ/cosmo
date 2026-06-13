<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCost;
use App\Models\RawMaterial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CostApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_calculate_cost_via_endpoint(): void
    {
        $mat = RawMaterial::factory()->create(['price_per_kg' => 500]);
        $product = Product::factory()->create([
            'category' => 'shampoing',
            'volume_ml' => 280,
            'units_per_carton' => 24,
        ]);
        $product->formulas()->create([
            'raw_material_id' => $mat->id,
            'percentage' => 5.0,
        ]);

        $response = $this->postJson('/api/costs/calculate', ['product_id' => $product->id]);
        $response->assertOk();
        $response->assertJsonStructure(['data' => ['id', 'total_cost']]);
    }

    public function test_can_get_cost_history(): void
    {
        $product = Product::factory()->create();
        ProductCost::factory()->count(3)->create(['product_id' => $product->id]);

        $response = $this->getJson("/api/products/{$product->id}/costs");
        $response->assertOk()->assertJsonCount(3, 'data');
    }

    public function test_can_get_latest_cost(): void
    {
        $product = Product::factory()->create();
        $cost = ProductCost::factory()->create(['product_id' => $product->id]);

        $response = $this->getJson("/api/products/{$product->id}/costs/latest");
        $response->assertOk()->assertJsonFragment(['id' => $cost->id]);
    }

    public function test_latest_cost_returns_null_when_none(): void
    {
        $product = Product::factory()->create();
        $this->getJson("/api/products/{$product->id}/costs/latest")
            ->assertOk()
            ->assertJson(['data' => null]);
    }
}
