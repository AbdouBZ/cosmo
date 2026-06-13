<?php

namespace Tests\Feature;

use App\Models\RawMaterial;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RawMaterialApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_raw_materials(): void
    {
        RawMaterial::factory()->count(3)->create();
        $response = $this->getJson('/api/raw-materials');
        $response->assertOk()->assertJsonCount(3, 'data');
    }

    public function test_can_create_raw_material(): void
    {
        $supplier = Supplier::factory()->create();
        $data = [
            'name' => 'Test Material',
            'unit' => 'kg',
            'price_per_kg' => 500,
            'supplier_id' => $supplier->id,
        ];
        $response = $this->postJson('/api/raw-materials', $data);
        $response->assertCreated()->assertJsonFragment(['name' => 'Test Material']);
    }

    public function test_can_show_raw_material(): void
    {
        $material = RawMaterial::factory()->create();
        $response = $this->getJson("/api/raw-materials/{$material->id}");
        $response->assertOk()->assertJsonFragment(['id' => $material->id]);
    }

    public function test_can_update_raw_material(): void
    {
        $material = RawMaterial::factory()->create(['price_per_kg' => 100]);
        $response = $this->putJson("/api/raw-materials/{$material->id}", [
            'name' => $material->name,
            'unit' => 'kg',
            'price_per_kg' => 200,
        ]);
        $response->assertOk();
        $this->assertEquals(200, $material->fresh()->price_per_kg);
    }

    public function test_price_change_creates_history(): void
    {
        $material = RawMaterial::factory()->create(['price_per_kg' => 100]);
        $this->putJson("/api/raw-materials/{$material->id}", [
            'name' => $material->name,
            'unit' => 'kg',
            'price_per_kg' => 200,
        ]);
        $this->assertDatabaseHas('raw_material_price_histories', [
            'raw_material_id' => $material->id,
            'old_price' => 100,
            'new_price' => 200,
        ]);
    }

    public function test_can_delete_raw_material(): void
    {
        $material = RawMaterial::factory()->create();
        $this->deleteJson("/api/raw-materials/{$material->id}")->assertOk();
        $this->assertSoftDeleted($material);
    }
}
