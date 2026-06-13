<?php

use App\Http\Controllers\Api\CostController;
use App\Http\Controllers\Api\PackagingMaterialController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductionRunController;
use App\Http\Controllers\Api\RawMaterialController;
use Illuminate\Support\Facades\Route;

Route::apiResource('raw-materials', RawMaterialController::class);
Route::get('raw-materials/{rawMaterial}/price-history', [RawMaterialController::class, 'priceHistory']);

Route::apiResource('packaging-materials', PackagingMaterialController::class);

Route::apiResource('products', ProductController::class);
Route::post('products/{product}/calculate-cost', [ProductController::class, 'calculateCost']);

Route::apiResource('production-runs', ProductionRunController::class);
Route::post('production-runs/plan', [ProductionRunController::class, 'plan']);
Route::post('production-runs/{productionRun}/complete', [ProductionRunController::class, 'complete']);

Route::post('costs/calculate', [CostController::class, 'calculate']);
Route::get('products/{product}/costs', [CostController::class, 'history']);
Route::get('products/{product}/costs/latest', [CostController::class, 'latest']);

Route::get('settings', [\App\Http\Controllers\Api\SystemSettingController::class, 'index']);
Route::put('settings', [\App\Http\Controllers\Api\SystemSettingController::class, 'update']);

Route::apiResource('categories', \App\Http\Controllers\Api\CategoryController::class);
Route::apiResource('units', \App\Http\Controllers\Api\UnitController::class);
