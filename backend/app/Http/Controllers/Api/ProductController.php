<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use App\Models\ProductFormula;
use App\Models\ProductPackagingConfig;
use App\Services\ProductCostCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['formulas.rawMaterial', 'packagingConfigs.packagingMaterial', 'costs', 'categories']);
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->boolean('active')) {
            $query->where('is_active', true);
        }
        return response()->json(['data' => $query->orderBy('name')->get()]);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = Product::create($request->safe()->except(['formulas', 'packaging', 'category_ids']));

        if ($request->has('formulas')) {
            foreach ($request->formulas as $formula) {
                ProductFormula::create([
                    'product_id' => $product->id,
                    'raw_material_id' => $formula['raw_material_id'],
                    'percentage' => $formula['percentage'],
                ]);
            }
        }

        if ($request->has('packaging')) {
            foreach ($request->packaging as $pkg) {
                ProductPackagingConfig::create([
                    'product_id' => $product->id,
                    'packaging_material_id' => $pkg['packaging_material_id'],
                    'role' => $pkg['role'],
                    'quantity' => $pkg['quantity'] ?? 1,
                ]);
            }
        }

        if ($request->filled('category_ids')) {
            $product->categories()->sync($request->input('category_ids'));
        }

        return response()->json(
            ['data' => $product->load(['formulas.rawMaterial', 'packagingConfigs.packagingMaterial', 'categories'])],
            201
        );
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'data' => $product->load(['formulas.rawMaterial', 'packagingConfigs.packagingMaterial', 'categories', 'costs' => function ($q) {
                $q->latest()->limit(10);
            }])
        ]);
    }

    public function update(StoreProductRequest $request, Product $product): JsonResponse
    {
        $product->update($request->safe()->except(['formulas', 'packaging', 'category_ids']));

        if ($request->has('formulas')) {
            $product->formulas()->delete();
            foreach ($request->formulas as $formula) {
                ProductFormula::create([
                    'product_id' => $product->id,
                    'raw_material_id' => $formula['raw_material_id'],
                    'percentage' => $formula['percentage'],
                ]);
            }
        }

        if ($request->has('packaging')) {
            $product->packagingConfigs()->delete();
            foreach ($request->packaging as $pkg) {
                ProductPackagingConfig::create([
                    'product_id' => $product->id,
                    'packaging_material_id' => $pkg['packaging_material_id'],
                    'role' => $pkg['role'],
                    'quantity' => $pkg['quantity'] ?? 1,
                ]);
            }
        }

        if ($request->has('category_ids')) {
            $product->categories()->sync($request->input('category_ids'));
        }

        return response()->json(['data' => $product->load(['formulas.rawMaterial', 'packagingConfigs.packagingMaterial', 'categories'])]);
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->delete();
        return response()->json(['message' => 'Supprimé'], 200);
    }

    public function calculateCost(Product $product, ProductCostCalculator $calculator): JsonResponse
    {
        $cost = $calculator->calculate($product);
        return response()->json(['data' => $cost->load('product')]);
    }
}
