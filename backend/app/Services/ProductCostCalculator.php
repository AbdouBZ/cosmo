<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductCost;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\DB;

class ProductCostCalculator
{
    public function calculate(Product $product, string $trigger = 'manual'): ProductCost
    {
        $batchKg = $product->batch_weight_kg ?? 100;
        $rawMaterialCost = $this->calculateRawMaterialCost($product, $batchKg);
        $overheadRate = $product->overhead_rate;
        $overheadAmount = $rawMaterialCost * $overheadRate;
        $adjustedMaterialCost = $rawMaterialCost + $overheadAmount;
        $unitsPerBatch = $this->calculateUnitsPerBatch($product);
        $materialCostPerUnit = $unitsPerBatch > 0 ? $adjustedMaterialCost / $unitsPerBatch : 0;
        $packagingCost = $this->calculatePackagingCost($product);

        $laborCost = $this->getCost($product, 'labor');
        $energyCost = $this->getCost($product, 'energy');
        $transportCost = $this->getCost($product, 'transport');
        $otherCosts = $this->getCost($product, 'other');
        $preparationCost = $this->getCost($product, 'preparation');
        $fillingCost = $this->getCost($product, 'filling');
        $weldingCost = $this->getCost($product, 'welding');
        $packingCost = $this->getCost($product, 'packing');

        $totalCost = $materialCostPerUnit + $packagingCost + $laborCost + $energyCost + $transportCost + $otherCosts
            + $preparationCost + $fillingCost + $weldingCost + $packingCost;

        return $this->saveCost($product, $trigger, [
            'raw_material_cost' => $rawMaterialCost,
            'overhead_rate' => $overheadRate,
            'overhead_amount' => $overheadAmount,
            'packaging_cost' => $packagingCost,
            'preparation_cost' => $preparationCost,
            'filling_cost' => $fillingCost,
            'welding_cost' => $weldingCost,
            'packing_cost' => $packingCost,
            'labor_cost' => $laborCost,
            'energy_cost' => $energyCost,
            'transport_cost' => $transportCost,
            'other_costs' => $otherCosts,
            'total_cost' => $totalCost,
            'margin_retail_pct' => $this->calculateMargin($totalCost, $product->selling_price_retail),
            'margin_wholesale_pct' => $this->calculateMargin($totalCost, $product->selling_price_wholesale),
            'margin_carton_pct' => $this->calculateMargin($totalCost * $product->units_per_carton, $product->selling_price_carton),
        ]);
    }

    public function calculateRawMaterialCost(Product $product, ?float $batchKg = null): float
    {
        $batchKg = $batchKg ?? $product->batch_weight_kg ?? 100;
        $formulas = $product->formulas()->with('rawMaterial')->get();
        $cost = 0;

        foreach ($formulas as $formula) {
            if (!$formula->rawMaterial) continue;
            $qtyKg = ($formula->percentage / 100) * $batchKg;
            $cost += $qtyKg * (float)$formula->rawMaterial->price_per_kg;
        }

        return $cost;
    }

    public function calculatePackagingCost(Product $product): float
    {
        $configs = $product->packagingConfigs()->with('packagingMaterial')->get();
        $cost = 0;

        foreach ($configs as $config) {
            if (!$config->packagingMaterial) continue;
            $cost += (float)$config->packagingMaterial->unit_price * $config->quantity;
        }

        return round($cost, 4);
    }

    public function calculateUnitsPerBatch(Product $product): int
    {
        if ($product->units_per_batch !== null) {
            return $product->units_per_batch;
        }

        if ($product->unit_weight_g !== null && $product->unit_weight_g > 0) {
            $batchKg = $product->batch_weight_kg ?? 100;
            return (int)(($batchKg * 1000) / $product->unit_weight_g);
        }

        return 1;
    }

    public function recalculateAllForMaterial(string $rawMaterialId): void
    {
        $products = Product::whereHas('formulas', function ($q) use ($rawMaterialId) {
            $q->where('raw_material_id', $rawMaterialId);
        })->get();

        foreach ($products as $product) {
            $this->calculate($product, 'price_change');
        }
    }

    private function calculateMargin(float $cost, ?float $price): ?float
    {
        if (!$price || $cost <= 0) return null;
        return round((($price - $cost) / $price) * 100, 4);
    }

    private function getCost(Product $product, string $type): float
    {
        $field = $type . '_cost';
        if ($product->$field !== null) {
            return (float)$product->$field;
        }
        return $this->getDefaultCost($type);
    }

    private function getDefaultCost(string $type): float
    {
        $setting = SystemSetting::where('key', $type . '_cost')->first();
        if ($setting) {
            return (float)$setting->value;
        }
        $defaults = [
            'labor' => 1.00,
            'energy' => 1.50,
            'transport' => 2.08,
            'other' => 1.00,
            'preparation' => 2.78,
            'filling' => 1.85,
            'welding' => 1.92,
            'packing' => 0.50,
        ];
        return $defaults[$type] ?? 0;
    }

    private function saveCost(Product $product, string $trigger, array $data): ProductCost
    {
        $data['product_id'] = $product->id;
        $data['computed_at'] = now();
        $data['trigger'] = $trigger;
        $data['selling_price_retail_snapshot'] = $product->selling_price_retail;
        $data['selling_price_wholesale_snapshot'] = $product->selling_price_wholesale;
        $data['selling_price_carton_snapshot'] = $product->selling_price_carton;

        return ProductCost::create($data);
    }
}
