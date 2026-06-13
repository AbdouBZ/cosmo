<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductionRun;
use App\Models\ProductionRunRawMaterial;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class ProductionPlanner
{
    public function calculateRawMaterialNeeds(Product $product, float $batchKg): array
    {
        $formulas = $product->formulas()->with('rawMaterial')->get();
        $needs = [];

        foreach ($formulas as $formula) {
            $qtyKg = ($formula->percentage / 100) * $batchKg;
            $needs[] = [
                'raw_material_id' => $formula->raw_material_id,
                'raw_material_name' => $formula->rawMaterial?->name,
                'percentage' => $formula->percentage,
                'quantity_kg' => round($qtyKg, 4),
                'current_price_per_kg' => $formula->rawMaterial?->price_per_kg ?? 0,
                'estimated_cost' => round($qtyKg * (float)($formula->rawMaterial?->price_per_kg ?? 0), 4),
                'stock_kg' => (float)($formula->rawMaterial?->stock_qty ?? 0),
            ];
        }

        return $needs;
    }

    public function calculatePackagingNeeds(Product $product, float $batchKg): array
    {
        $packagingConfigs = $product->packagingConfigs()->with('packagingMaterial')->get();
        $unitsPerBatch = $this->calculateUnitsPerBatch($product, $batchKg);
        $needs = [];

        foreach ($packagingConfigs as $config) {
            $totalQty = $unitsPerBatch * $config->quantity;
            $needs[] = [
                'packaging_material_id' => $config->packaging_material_id,
                'packaging_material_name' => $config->packagingMaterial?->name,
                'role' => $config->role,
                'quantity_per_unit' => $config->quantity,
                'total_quantity' => round($totalQty, 4),
                'current_unit_price' => $config->packagingMaterial?->unit_price ?? 0,
                'estimated_cost' => round($totalQty * (float)($config->packagingMaterial?->unit_price ?? 0), 4),
                'stock_qty' => (int)($config->packagingMaterial?->stock_qty ?? 0),
            ];
        }

        return $needs;
    }

    public function calculateUnitsPerBatch(Product $product, float $batchKg): int
    {
        if ($product->units_per_batch !== null) {
            return $product->units_per_batch;
        }
        if ($product->unit_weight_g !== null && $product->unit_weight_g > 0) {
            return (int)(($batchKg * 1000) / $product->unit_weight_g);
        }
        return 1;
    }

    public function planRun(Product $product, float $batchKg, string $productionDate, ?string $notes = null): ProductionRun
    {
        $lotNumber = 'LOT-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        return DB::transaction(function () use ($product, $batchKg, $productionDate, $notes, $lotNumber) {
            $run = ProductionRun::create([
                'product_id' => $product->id,
                'lot_number' => $lotNumber,
                'batch_kg' => $batchKg,
                'production_date' => $productionDate,
                'status' => 'planned',
                'notes' => $notes,
            ]);

            $formulas = $product->formulas()->with('rawMaterial')->get();
            $movedAt = now();

            foreach ($formulas as $formula) {
                $qtyKg = ($formula->percentage / 100) * $batchKg;

                ProductionRunRawMaterial::create([
                    'production_run_id' => $run->id,
                    'raw_material_id' => $formula->raw_material_id,
                    'planned_quantity_kg' => round($qtyKg, 4),
                    'unit_cost_at_planning' => $formula->rawMaterial?->price_per_kg ?? 0,
                ]);

                if ($formula->rawMaterial) {
                    $formula->rawMaterial->decrement('stock_qty', $qtyKg);
                }

                StockMovement::create([
                    'entity_type' => 'raw_material',
                    'entity_id' => $formula->raw_material_id,
                    'movement_type' => 'production_reservation',
                    'quantity' => -$qtyKg,
                    'unit_cost' => $formula->rawMaterial?->price_per_kg ?? 0,
                    'total_cost' => $qtyKg * (float)($formula->rawMaterial?->price_per_kg ?? 0),
                    'reference_id' => $run->id,
                    'reference_type' => 'production_run',
                    'moved_at' => $movedAt,
                ]);
            }

            $packagingConfigs = $product->packagingConfigs()->with('packagingMaterial')->get();
            $unitsPerBatch = $this->calculateUnitsPerBatch($product, $batchKg);

            foreach ($packagingConfigs as $config) {
                $qtyUsed = $unitsPerBatch * $config->quantity;

                if ($config->packagingMaterial) {
                    $config->packagingMaterial->decrement('stock_qty', $qtyUsed);
                }

                StockMovement::create([
                    'entity_type' => 'packaging',
                    'entity_id' => $config->packaging_material_id,
                    'movement_type' => 'production_reservation',
                    'quantity' => -$qtyUsed,
                    'unit_cost' => $config->packagingMaterial?->unit_price ?? 0,
                    'total_cost' => $qtyUsed * (float)($config->packagingMaterial?->unit_price ?? 0),
                    'reference_id' => $run->id,
                    'reference_type' => 'production_run',
                    'moved_at' => $movedAt,
                ]);
            }

            return $run;
        });
    }

    public function cancelRun(ProductionRun $run): ProductionRun
    {
        return DB::transaction(function () use ($run) {
            if ($run->status !== 'planned') {
                throw new \InvalidArgumentException('Seuls les ordres planifiés peuvent être annulés.');
            }

            $movedAt = now();
            $rawMaterials = $run->rawMaterials()->with('rawMaterial')->get();

            foreach ($rawMaterials as $pivot) {
                $qty = $pivot->planned_quantity_kg;

                if ($pivot->rawMaterial) {
                    $pivot->rawMaterial->increment('stock_qty', $qty);
                }

                StockMovement::create([
                    'entity_type' => 'raw_material',
                    'entity_id' => $pivot->raw_material_id,
                    'movement_type' => 'production_cancellation',
                    'quantity' => $qty,
                    'unit_cost' => $pivot->unit_cost_at_planning ?? 0,
                    'total_cost' => $qty * (float)($pivot->unit_cost_at_planning ?? 0),
                    'reference_id' => $run->id,
                    'reference_type' => 'production_run',
                    'moved_at' => $movedAt,
                ]);
            }

            $packagingConfigs = $run->product->packagingConfigs()->with('packagingMaterial')->get();
            $unitsPerBatch = $this->calculateUnitsPerBatch($run->product, $run->batch_kg);

            foreach ($packagingConfigs as $config) {
                $qty = $unitsPerBatch * $config->quantity;

                if ($config->packagingMaterial) {
                    $config->packagingMaterial->increment('stock_qty', $qty);
                }

                StockMovement::create([
                    'entity_type' => 'packaging',
                    'entity_id' => $config->packaging_material_id,
                    'movement_type' => 'production_cancellation',
                    'quantity' => $qty,
                    'unit_cost' => $config->packagingMaterial?->unit_price ?? 0,
                    'total_cost' => $qty * (float)($config->packagingMaterial?->unit_price ?? 0),
                    'reference_id' => $run->id,
                    'reference_type' => 'production_run',
                    'moved_at' => $movedAt,
                ]);
            }

            $run->update(['status' => 'cancelled']);

            return $run;
        });
    }

    public function completeRun(ProductionRun $run, int $unitsProduced, ?int $cartonsProduced = null, ?float $actualYieldPct = null): ProductionRun
    {
        $run->update([
            'units_produced' => $unitsProduced,
            'cartons_produced' => $cartonsProduced,
            'actual_yield_pct' => $actualYieldPct,
            'status' => 'completed',
        ]);

        return $run;
    }

    public function recordActualMaterialUsage(ProductionRun $run, array $actualUsages = []): void
    {
        $movedAt = now();
        $rawMaterials = $run->rawMaterials()->with('rawMaterial')->get();

        foreach ($rawMaterials as $pivot) {
            $actualQty = $actualUsages[$pivot->raw_material_id] ?? $pivot->planned_quantity_kg;
            $currentPrice = $pivot->rawMaterial?->price_per_kg ?? $pivot->unit_cost_at_planning ?? 0;

            $pivot->update([
                'actual_quantity_kg' => $actualQty,
                'unit_cost_at_execution' => $currentPrice,
            ]);

            $diff = $actualQty - $pivot->planned_quantity_kg;

            if (abs($diff) > 0.0001) {
                $pivot->rawMaterial?->decrement('stock_qty', $diff);

                StockMovement::create([
                    'entity_type' => 'raw_material',
                    'entity_id' => $pivot->raw_material_id,
                    'movement_type' => 'production_adjustment',
                    'quantity' => -$diff,
                    'unit_cost' => $currentPrice,
                    'total_cost' => $diff * (float)$currentPrice,
                    'reference_id' => $run->id,
                    'reference_type' => 'production_run',
                    'moved_at' => $movedAt,
                ]);
            }
        }

        $product = $run->product;
        $unitsProduced = $run->units_produced ?? 0;

        StockMovement::create([
            'entity_type' => 'finished_product',
            'entity_id' => $product->id,
            'movement_type' => 'production_output',
            'quantity' => $unitsProduced,
            'unit_cost' => $this->calculateUnitCost($run),
            'reference_id' => $run->id,
            'reference_type' => 'production_run',
            'moved_at' => $movedAt,
        ]);

        $product->increment('stock_qty', $unitsProduced);
    }

    private function calculateUnitCost(ProductionRun $run): float
    {
        $totalCost = $run->rawMaterials->sum(function ($pivot) {
            $qty = $pivot->actual_quantity_kg ?? $pivot->planned_quantity_kg;
            $cost = $pivot->unit_cost_at_execution ?? $pivot->unit_cost_at_planning ?? 0;
            return $qty * (float)$cost;
        });

        $units = $run->units_produced ?? 1;
        return $units > 0 ? round($totalCost / $units, 4) : 0;
    }
}
