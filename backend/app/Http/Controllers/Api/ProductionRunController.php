<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductionRun;
use App\Services\ProductionPlanner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductionRunController extends Controller
{
    public function __construct(
        private readonly ProductionPlanner $planner
    ) {}

    public function index(): JsonResponse
    {
        $runs = ProductionRun::with('product')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['data' => $runs]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|string|exists:products,id',
            'batch_kg' => 'required|numeric|min:0.001|max:10000',
            'production_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        $run = DB::transaction(function () use ($product, $validated) {
            return $this->planner->planRun(
                $product,
                $validated['batch_kg'],
                $validated['production_date'],
                $validated['notes'] ?? null,
            );
        });

        $run->load('product');

        return response()->json(['data' => $run], 201);
    }

    public function show(string $id): JsonResponse
    {
        $run = ProductionRun::with([
            'product',
            'product.formulas.rawMaterial',
            'product.packagingConfigs.packagingMaterial',
            'rawMaterials.rawMaterial',
        ])->findOrFail($id);
        return response()->json(['data' => $run]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $run = ProductionRun::findOrFail($id);

        $validated = $request->validate([
            'batch_kg' => 'sometimes|numeric|min:0.001|max:10000',
            'production_date' => 'sometimes|date',
            'status' => 'sometimes|in:planned,in_progress,completed,cancelled',
            'units_produced' => 'sometimes|integer|min:0',
            'cartons_produced' => 'sometimes|integer|min:0',
            'actual_yield_pct' => 'sometimes|numeric|min:0|max:100',
            'notes' => 'nullable|string|max:1000',
        ]);

        $run->update($validated);
        $run->load('product');

        return response()->json(['data' => $run]);
    }

    public function destroy(string $id): JsonResponse
    {
        $run = ProductionRun::findOrFail($id);

        if ($run->status === 'planned') {
            DB::transaction(function () use ($run) {
                $this->planner->cancelRun($run);
            });
        } elseif (in_array($run->status, ['in_progress', 'completed'], true)) {
            return response()->json(['message' => 'Impossible d\'annuler un ordre en cours ou terminé.'], 422);
        } else {
            $run->delete();
        }

        return response()->json(['message' => 'Ordre de production annulé'], 200);
    }

    public function plan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|string|exists:products,id',
            'batch_kg' => 'required|numeric|min:0.001|max:10000',
        ]);

        $product = Product::with(['formulas.rawMaterial', 'packagingConfigs.packagingMaterial'])->findOrFail($validated['product_id']);

        if ($product->formulas->isEmpty()) {
            return response()->json([
                'message' => 'Ce produit n\'a pas de formule. Ajoutez des ingrédients d\'abord.',
            ], 422);
        }

        $batchKg = (float)$validated['batch_kg'];
        $rawMaterialNeeds = $this->planner->calculateRawMaterialNeeds($product, $batchKg);
        $packagingNeeds = $this->planner->calculatePackagingNeeds($product, $batchKg);
        $unitsProduced = $this->planner->calculateUnitsPerBatch($product, $batchKg);

        $totalEstimatedCost = array_sum(array_column($rawMaterialNeeds, 'estimated_cost'))
            + array_sum(array_column($packagingNeeds, 'estimated_cost'));

        return response()->json([
            'data' => [
                'product' => ['id' => $product->id, 'name' => $product->name],
                'batch_kg' => $batchKg,
                'units_produced' => $unitsProduced,
                'raw_material_needs' => $rawMaterialNeeds,
                'packaging_needs' => $packagingNeeds,
                'total_estimated_cost' => round($totalEstimatedCost, 4),
            ],
        ]);
    }

    public function complete(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'units_produced' => 'required|integer|min:1',
            'cartons_produced' => 'sometimes|integer|min:0',
            'actual_yield_pct' => 'sometimes|numeric|min:0|max:100',
            'actual_material_usage' => 'sometimes|array',
            'actual_material_usage.*' => 'numeric|min:0',
        ]);

        $run = ProductionRun::with('product.formulas.rawMaterial', 'rawMaterials')->findOrFail($id);

        if ($run->status !== 'in_progress') {
            return response()->json(['message' => 'Seuls les ordres en cours peuvent être terminés.'], 422);
        }

        DB::transaction(function () use ($run, $validated) {
            $this->planner->completeRun(
                $run,
                $validated['units_produced'],
                $validated['cartons_produced'] ?? null,
                $validated['actual_yield_pct'] ?? null,
            );

            $this->planner->recordActualMaterialUsage(
                $run,
                $validated['actual_material_usage'] ?? [],
            );
        });

        $run->load('product');

        return response()->json(['data' => $run]);
    }
}
