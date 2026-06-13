<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Unit::orderBy('name')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:10',
            'type' => 'sometimes|in:weight,volume,quantity',
        ]);

        $unit = Unit::create([
            'name' => $validated['name'],
            'symbol' => $validated['symbol'],
            'type' => $validated['type'] ?? 'quantity',
        ]);

        return response()->json(['data' => $unit], 201);
    }

    public function update(Request $request, Unit $unit): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'symbol' => 'sometimes|string|max:10',
            'type' => 'sometimes|in:weight,volume,quantity',
            'is_active' => 'sometimes|boolean',
        ]);

        $unit->update($validated);
        return response()->json(['data' => $unit]);
    }

    public function destroy(Unit $unit): JsonResponse
    {
        $unit->delete();
        return response()->json(['message' => 'Unité supprimée'], 200);
    }
}
