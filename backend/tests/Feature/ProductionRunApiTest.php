<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductionRun;
use App\Models\RawMaterial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionRunApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_production_runs(): void
    {
        ProductionRun::factory()->count(3)->create();

        $response = $this->getJson('/api/production-runs');
        $response->assertOk()->assertJsonCount(3, 'data');
    }

    public function test_can_create_production_run(): void
    {
        $product = Product::factory()->create();

        $response = $this->postJson('/api/production-runs', [
            'product_id' => $product->id,
            'batch_kg' => 100,
            'production_date' => '2026-06-15',
            'notes' => 'Test batch',
        ]);

        $response->assertCreated()->assertJsonFragment(['batch_kg' => '100.000']);
    }

    public function test_can_show_production_run(): void
    {
        $run = ProductionRun::factory()->create();

        $response = $this->getJson("/api/production-runs/{$run->id}");
        $response->assertOk()->assertJsonFragment(['id' => $run->id]);
    }

    public function test_can_update_production_run(): void
    {
        $run = ProductionRun::factory()->create(['batch_kg' => 50]);

        $this->putJson("/api/production-runs/{$run->id}", [
            'batch_kg' => 200,
        ])->assertOk();

        $this->assertEquals('200.000', $run->fresh()->batch_kg);
    }

    public function test_can_delete_production_run(): void
    {
        $run = ProductionRun::factory()->create();

        $this->deleteJson("/api/production-runs/{$run->id}")->assertOk();
        $this->assertSoftDeleted($run);
    }

    public function test_can_plan_material_needs(): void
    {
        $mat = RawMaterial::factory()->create(['price_per_kg' => 500]);
        $product = Product::factory()->create(['category' => 'shampoing', 'volume_ml' => 280, 'units_per_carton' => 24]);
        $product->formulas()->create([
            'raw_material_id' => $mat->id,
            'percentage' => 10.0,
        ]);

        $response = $this->postJson('/api/production-runs/plan', [
            'product_id' => $product->id,
            'batch_kg' => 100,
        ]);

        $response->assertOk();
        $response->assertJsonStructure(['data' => ['raw_material_needs', 'total_estimated_cost']]);
    }

    public function test_plan_returns_error_when_no_formula(): void
    {
        $product = Product::factory()->create();

        $response = $this->postJson('/api/production-runs/plan', [
            'product_id' => $product->id,
            'batch_kg' => 100,
        ]);

        $response->assertStatus(422);
    }
}
