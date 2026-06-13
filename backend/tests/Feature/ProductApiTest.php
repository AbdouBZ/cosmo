<?php

namespace Tests\Feature;

use App\Models\PackagingMaterial;
use App\Models\Product;
use App\Models\RawMaterial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_products(): void
    {
        Product::factory()->count(3)->create();
        $response = $this->getJson('/api/products');
        $response->assertOk()->assertJsonCount(3, 'data');
    }

    public function test_can_create_product(): void
    {
        $mat = RawMaterial::factory()->create();
        $pkg = PackagingMaterial::factory()->create();

        $data = [
            'name' => 'Shampoing Test',
            'category' => 'shampoing',
            'volume_ml' => 280,
            'units_per_carton' => 24,
            'selling_price_retail' => 75,
            'formulas' => [
                ['raw_material_id' => $mat->id, 'percentage' => 10.0],
            ],
            'packaging' => [
                ['packaging_material_id' => $pkg->id, 'role' => 'primary_container', 'quantity' => 1],
            ],
        ];

        $response = $this->postJson('/api/products', $data);
        $response->assertCreated()->assertJsonFragment(['name' => 'Shampoing Test']);
    }

    public function test_can_show_product(): void
    {
        $product = Product::factory()->create();
        $response = $this->getJson("/api/products/{$product->id}");
        $response->assertOk();
    }

    public function test_can_update_product(): void
    {
        $product = Product::factory()->create(['name' => 'Old Name']);
        $this->putJson("/api/products/{$product->id}", [
            'name' => 'New Name',
            'category' => $product->category,
            'units_per_carton' => $product->units_per_carton,
        ])->assertOk();
        $this->assertEquals('New Name', $product->fresh()->name);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::factory()->create();
        $this->deleteJson("/api/products/{$product->id}")->assertOk();
        $this->assertSoftDeleted($product);
    }

    public function test_can_calculate_product_cost(): void
    {
        $mat = RawMaterial::factory()->create(['price_per_kg' => 480]);
        $product = Product::factory()->create([
            'category' => 'shampoing',
            'volume_ml' => 280,
            'units_per_carton' => 24,
        ]);
        $product->formulas()->create([
            'raw_material_id' => $mat->id,
            'percentage' => 10.0,
        ]);

        $response = $this->postJson("/api/products/{$product->id}/calculate-cost");
        $response->assertOk();
        $response->assertJsonStructure(['data' => ['id', 'product_id', 'total_cost', 'computed_at']]);
    }
}
