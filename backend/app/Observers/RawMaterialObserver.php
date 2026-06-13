<?php

namespace App\Observers;

use App\Models\RawMaterial;
use App\Models\RawMaterialPriceHistory;
use App\Services\ProductCostCalculator;

class RawMaterialObserver
{
    public function updated(RawMaterial $rawMaterial): void
    {
        if ($rawMaterial->wasChanged('price_per_kg')) {
            RawMaterialPriceHistory::create([
                'raw_material_id' => $rawMaterial->id,
                'old_price' => $rawMaterial->getOriginal('price_per_kg'),
                'new_price' => $rawMaterial->price_per_kg,
                'price_change_date' => now(),
                'source' => 'manual',
            ]);

            app(ProductCostCalculator::class)->recalculateAllForMaterial($rawMaterial->id);
        }
    }
}
