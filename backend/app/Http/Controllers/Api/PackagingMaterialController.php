<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePackagingMaterialRequest;
use App\Models\PackagingMaterial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PackagingMaterialController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = PackagingMaterial::with('categories');
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->boolean('active')) {
            $query->where('is_active', true);
        }
        return response()->json(['data' => $query->orderBy('name')->get()]);
    }

    public function store(StorePackagingMaterialRequest $request): JsonResponse
    {
        $material = PackagingMaterial::create($request->safe()->except(['category_ids']));
        if ($request->filled('category_ids')) {
            $material->categories()->sync($request->input('category_ids'));
        }
        return response()->json(['data' => $material->load('categories')], 201);
    }

    public function show(PackagingMaterial $packagingMaterial): JsonResponse
    {
        return response()->json(['data' => $packagingMaterial->load('categories')]);
    }

    public function update(StorePackagingMaterialRequest $request, PackagingMaterial $packagingMaterial): JsonResponse
    {
        $packagingMaterial->update($request->safe()->except(['category_ids']));
        if ($request->has('category_ids')) {
            $packagingMaterial->categories()->sync($request->input('category_ids'));
        }
        return response()->json(['data' => $packagingMaterial->load('categories')]);
    }

    public function destroy(PackagingMaterial $packagingMaterial): JsonResponse
    {
        $packagingMaterial->delete();
        return response()->json(['message' => 'Supprimé'], 200);
    }
}
