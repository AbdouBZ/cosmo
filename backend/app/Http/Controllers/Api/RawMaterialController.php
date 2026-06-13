<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRawMaterialRequest;
use App\Models\RawMaterial;
use App\Models\RawMaterialPriceHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RawMaterialController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = RawMaterial::with(['supplier', 'categories']);
        if ($request->boolean('active')) {
            $query->where('is_active', true);
        }
        return response()->json(['data' => $query->orderBy('name')->get()]);
    }

    public function store(StoreRawMaterialRequest $request): JsonResponse
    {
        $material = RawMaterial::create($request->safe()->except(['category_ids']));
        if ($request->filled('category_ids')) {
            $material->categories()->sync($request->input('category_ids'));
        }
        return response()->json(['data' => $material->load(['supplier', 'categories'])], 201);
    }

    public function show(RawMaterial $rawMaterial): JsonResponse
    {
        return response()->json(['data' => $rawMaterial->load(['supplier', 'priceHistories', 'categories'])]);
    }

    public function update(StoreRawMaterialRequest $request, RawMaterial $rawMaterial): JsonResponse
    {
        $rawMaterial->update($request->safe()->except(['category_ids']));
        if ($request->has('category_ids')) {
            $rawMaterial->categories()->sync($request->input('category_ids'));
        }
        return response()->json(['data' => $rawMaterial->load(['supplier', 'categories'])]);
    }

    public function destroy(RawMaterial $rawMaterial): JsonResponse
    {
        $rawMaterial->delete();
        return response()->json(['message' => 'Supprimé'], 200);
    }

    public function priceHistory(RawMaterial $rawMaterial): JsonResponse
    {
        return response()->json([
            'data' => $rawMaterial->priceHistories()->orderByDesc('price_change_date')->get()
        ]);
    }
}
