<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\ProductFormula;
use App\Models\RawMaterial;
use App\Services\ProductCostCalculator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCostCalculatorTest extends TestCase
{
    use RefreshDatabase;

    private ProductCostCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = app(ProductCostCalculator::class);
    }

    public function test_calculates_raw_material_cost_for_shampoo(): void
    {
        $texapon = RawMaterial::factory()->create([
            'name' => 'Texapon N 70',
            'price_per_kg' => 480,
            'unit' => 'kg',
        ]);
        $eau = RawMaterial::factory()->create([
            'name' => 'Eau',
            'price_per_kg' => 5,
            'unit' => 'kg',
        ]);
        $parfum = RawMaterial::factory()->create([
            'name' => 'Parfum Shampoing',
            'price_per_kg' => 3500,
            'unit' => 'kg',
        ]);

        $product = Product::factory()->create([
            'name' => 'Shampoing Test',
            'category' => 'shampoing',
            'volume_ml' => 280,
            'units_per_carton' => 24,
            'overhead_rate' => 0.045,
        ]);

        ProductFormula::create([
            'product_id' => $product->id,
            'raw_material_id' => $texapon->id,
            'percentage' => 10.0,
        ]);
        ProductFormula::create([
            'product_id' => $product->id,
            'raw_material_id' => $eau->id,
            'percentage' => 85.0,
        ]);
        ProductFormula::create([
            'product_id' => $product->id,
            'raw_material_id' => $parfum->id,
            'percentage' => 0.2,
        ]);

        $cost = $this->calculator->calculateRawMaterialCost($product);
        $expected = (10 * 480) + (85 * 5) + (0.2 * 3500);
        $this->assertEquals($expected, $cost);
    }

    public function test_calculates_units_per_batch_for_liquid(): void
    {
        $product = Product::factory()->create([
            'volume_ml' => 280,
            'unit_weight_g' => 280,
        ]);
        $this->assertEquals(357, $this->calculator->calculateUnitsPerBatch($product));
    }

    public function test_calculates_units_per_batch_for_savon(): void
    {
        $product = Product::factory()->create([
            'unit_weight_g' => 200,
        ]);
        $this->assertEquals(500, $this->calculator->calculateUnitsPerBatch($product));
    }

    public function test_uses_explicit_units_per_batch(): void
    {
        $product = Product::factory()->create([
            'units_per_batch' => 10,
        ]);
        $this->assertEquals(10, $this->calculator->calculateUnitsPerBatch($product));
    }

    public function test_full_cost_calculation_creates_record(): void
    {
        $mat = RawMaterial::factory()->create(['price_per_kg' => 500]);
        $product = Product::factory()->create([
            'category' => 'shampoing',
            'volume_ml' => 280,
            'units_per_carton' => 24,
            'selling_price_retail' => 75,
            'selling_price_wholesale' => 86.25,
            'selling_price_carton' => 1800,
        ]);
        ProductFormula::create([
            'product_id' => $product->id,
            'raw_material_id' => $mat->id,
            'percentage' => 10.0,
        ]);

        $cost = $this->calculator->calculate($product);

        $this->assertDatabaseHas('product_costs', ['id' => $cost->id]);
        $this->assertNotNull($cost->total_cost);
        $this->assertEquals('manual', $cost->trigger);
        $this->assertEquals(75, $cost->selling_price_retail_snapshot);
    }

    public function test_calculate_returns_margins(): void
    {
        $mat = RawMaterial::factory()->create(['price_per_kg' => 100]);
        $product = Product::factory()->create([
            'category' => 'shampoing',
            'volume_ml' => 280,
            'units_per_carton' => 24,
            'selling_price_retail' => 100,
        ]);
        ProductFormula::create([
            'product_id' => $product->id,
            'raw_material_id' => $mat->id,
            'percentage' => 1.0,
        ]);

        $cost = $this->calculator->calculate($product);
        $this->assertNotNull($cost->margin_retail_pct);
    }
}
