<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'volume_ml' => 'nullable|integer|min:0',
            'units_per_carton' => 'required|integer|min:1',
            'selling_price_retail' => 'nullable|numeric|min:0',
            'selling_price_wholesale' => 'nullable|numeric|min:0',
            'selling_price_carton' => 'nullable|numeric|min:0',
            'overhead_rate' => 'nullable|numeric|min:0|max:1',
            'stock_qty' => 'nullable|integer|min:0',
            'stock_alert_threshold' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'notes' => 'nullable|string',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'string|exists:categories,id',
            'formulas' => 'nullable|array',
            'formulas.*.raw_material_id' => 'required_with:formulas|string|exists:raw_materials,id',
            'formulas.*.percentage' => 'required_with:formulas|numeric|min:0|max:100',
            'packaging' => 'nullable|array',
            'packaging.*.packaging_material_id' => 'required_with:packaging|string|exists:packaging_materials,id',
            'packaging.*.role' => 'required_with:packaging|in:primary_container,cap,label,box,carton,accessory,other',
            'packaging.*.quantity' => 'nullable|numeric|min:0',
            'batch_weight_kg' => 'nullable|numeric|min:0',
            'unit_weight_g' => 'nullable|numeric|min:0',
            'units_per_batch' => 'nullable|integer|min:1',
            'preparation_cost' => 'nullable|numeric|min:0',
            'filling_cost' => 'nullable|numeric|min:0',
            'welding_cost' => 'nullable|numeric|min:0',
            'packing_cost' => 'nullable|numeric|min:0',
            'energy_cost' => 'nullable|numeric|min:0',
            'labor_cost' => 'nullable|numeric|min:0',
            'transport_cost' => 'nullable|numeric|min:0',
            'other_costs' => 'nullable|numeric|min:0',
        ];
    }
}
