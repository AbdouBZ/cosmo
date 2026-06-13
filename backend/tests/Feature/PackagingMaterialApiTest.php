<?php

namespace Tests\Feature;

use App\Models\PackagingMaterial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackagingMaterialApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_packaging(): void
    {
        PackagingMaterial::factory()->count(3)->create();
        $response = $this->getJson('/api/packaging-materials');
        $response->assertOk()->assertJsonCount(3, 'data');
    }

    public function test_can_create_packaging(): void
    {
        $data = [
            'name' => 'Flacon Test 500ml',
            'type' => 'bottle',
            'unit_price' => 15.50,
            'volume_ml' => 500,
            'stock_qty' => 100,
        ];
        $response = $this->postJson('/api/packaging-materials', $data);
        $response->assertCreated()->assertJsonFragment(['name' => 'Flacon Test 500ml']);
    }

    public function test_can_show_packaging(): void
    {
        $item = PackagingMaterial::factory()->create();
        $response = $this->getJson("/api/packaging-materials/{$item->id}");
        $response->assertOk();
    }

    public function test_can_update_packaging(): void
    {
        $item = PackagingMaterial::factory()->create(['unit_price' => 10]);
        $this->putJson("/api/packaging-materials/{$item->id}", [
            'name' => $item->name,
            'type' => $item->type,
            'unit_price' => 20,
        ])->assertOk();
        $this->assertEquals(20, $item->fresh()->unit_price);
    }

    public function test_can_delete_packaging(): void
    {
        $item = PackagingMaterial::factory()->create();
        $this->deleteJson("/api/packaging-materials/{$item->id}")->assertOk();
        $this->assertSoftDeleted($item);
    }

    public function test_can_filter_by_type(): void
    {
        PackagingMaterial::factory()->create(['type' => 'bottle', 'name' => 'Bottle A']);
        PackagingMaterial::factory()->create(['type' => 'cap', 'name' => 'Cap B']);
        $response = $this->getJson('/api/packaging-materials?type=bottle');
        $response->assertOk()->assertJsonCount(1);
    }
}
