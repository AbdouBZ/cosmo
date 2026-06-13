<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCost;
use App\Services\ProductCostCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CostController extends Controller
{
    public function __construct(
        private ProductCostCalculator $calculator
    ) {}

    public function calculate(Request $request): JsonResponse
    {
        $request->validate(['product_id' => 'required|string|exists:products,id']);
        $product = Product::findOrFail($request->product_id);
        $cost = $this->calculator->calculate($product, 'manual');
        return response()->json(['data' => $cost->load('product')]);
    }

    public function history(Product $product): JsonResponse
    {
        return response()->json([
            'data' => $product->costs()->orderByDesc('computed_at')->limit(50)->get()
        ]);
    }

    public function latest(Product $product): JsonResponse
    {
        $cost = $product->costs()->latest()->first();
        return response()->json(['data' => $cost]);
    }
}
