<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\RawMaterial;
use App\Services\ProductionPlanner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionPlannerTest extends TestCase
{
    use RefreshDatabase;

    private ProductionPlanner $planner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->planner = app(ProductionPlanner::class);
    }

    public function test_calculates_raw_material_needs(): void
    {
        $mat = RawMaterial::factory()->create(['price_per_kg' => 500]);
        $product = Product::factory()->create();
        $product->formulas()->create([
            'raw_material_id' => $mat->id,
            'percentage' => 10.0,
        ]);

        $needs = $this->planner->calculateRawMaterialNeeds($product, 100);

        $this->assertCount(1, $needs);
        $this->assertEquals(10.0, $needs[0]['quantity_kg']);
        $this->assertEquals(5000.0, $needs[0]['estimated_cost']);
    }

    public function test_plans_a_run_snapshots_material_needs(): void
    {
        $mat = RawMaterial::factory()->create(['price_per_kg' => 400]);
        $product = Product::factory()->create();
        $product->formulas()->create([
            'raw_material_id' => $mat->id,
            'percentage' => 15.0,
        ]);

        $run = $this->planner->planRun($product, 200, '2026-06-20', 'Test');

        $this->assertEquals('planned', $run->status);
        $this->assertEquals(200, $run->batch_kg);
        $this->assertStringStartsWith('LOT-', $run->lot_number);

        $this->assertDatabaseHas('production_run_raw_materials', [
            'production_run_id' => $run->id,
            'raw_material_id' => $mat->id,
            'planned_quantity_kg' => 30.0,
            'unit_cost_at_planning' => 400,
        ]);
    }

    public function test_completes_a_run(): void
    {
        $product = Product::factory()->create();

        $run = $this->planner->planRun($product, 100, '2026-06-20');
        $this->planner->completeRun($run, 500);

        $this->assertEquals('completed', $run->fresh()->status);
        $this->assertEquals(500, $run->fresh()->units_produced);
    }

    public function test_records_actual_material_usage(): void
    {
        $mat = RawMaterial::factory()->create(['price_per_kg' => 800]);
        $product = Product::factory()->create();
        $product->formulas()->create([
            'raw_material_id' => $mat->id,
            'percentage' => 25.0,
        ]);

        $run = $this->planner->planRun($product, 50, '2026-06-20');
        $this->planner->completeRun($run, 250);
        $this->planner->recordActualMaterialUsage($run, [$mat->id => 13.0]);

        $this->assertDatabaseHas('production_run_raw_materials', [
            'production_run_id' => $run->id,
            'raw_material_id' => $mat->id,
            'actual_quantity_kg' => 13.0,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'entity_type' => 'raw_material',
            'entity_id' => $mat->id,
            'movement_type' => 'production_use',
            'quantity' => -13.0,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'entity_type' => 'finished_product',
            'entity_id' => $product->id,
            'movement_type' => 'production_output',
            'quantity' => 250,
        ]);
    }

    public function test_uses_planned_quantity_when_no_actual_given(): void
    {
        $mat = RawMaterial::factory()->create(['price_per_kg' => 800]);
        $product = Product::factory()->create();
        $product->formulas()->create([
            'raw_material_id' => $mat->id,
            'percentage' => 25.0,
        ]);

        $run = $this->planner->planRun($product, 50, '2026-06-20');
        $this->planner->completeRun($run, 250);
        $this->planner->recordActualMaterialUsage($run);

        $this->assertDatabaseHas('stock_movements', [
            'entity_type' => 'raw_material',
            'entity_id' => $mat->id,
            'movement_type' => 'production_use',
            'quantity' => -12.5,
        ]);
    }
}
