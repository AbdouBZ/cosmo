<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRawMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'unit' => 'required|in:kg,L,g',
            'unit_id' => 'nullable|string|exists:units,id',
            'price_per_kg' => 'required|numeric|min:0',
            'supplier_id' => 'nullable|string|exists:suppliers,id',
            'stock_qty' => 'nullable|numeric|min:0',
            'stock_alert_threshold' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'string|exists:categories,id',
        ];
    }
}
