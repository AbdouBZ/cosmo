<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    public function index(): JsonResponse
    {
        $settings = SystemSetting::whereIn('key', [
            'labor_cost', 'energy_cost', 'transport_cost', 'other_cost',
            'default_overhead_rate',
        ])->get()->keyBy('key');

        return response()->json(['data' => $settings]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'labor_cost' => 'sometimes|numeric|min:0',
            'energy_cost' => 'sometimes|numeric|min:0',
            'transport_cost' => 'sometimes|numeric|min:0',
            'other_cost' => 'sometimes|numeric|min:0',
            'default_overhead_rate' => 'sometimes|numeric|min:0|max:100',
        ]);

        foreach ($validated as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => (string)$value, 'type' => 'decimal']
            );
        }

        $settings = SystemSetting::whereIn('key', array_keys($validated))->get()->keyBy('key');

        return response()->json(['data' => $settings]);
    }
}
