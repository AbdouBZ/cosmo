<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePackagingMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'type' => 'required|in:bottle,cap,box,label,bag,carton_box,accessory,other',
            'volume_ml' => 'nullable|integer|min:0',
            'unit_price' => 'required|numeric|min:0',
            'unit_price_ikhlas' => 'nullable|numeric|min:0',
            'carton_qty' => 'nullable|integer|min:1',
            'carton_price' => 'nullable|numeric|min:0',
            'carton_price_ikhlas' => 'nullable|numeric|min:0',
            'dimensions' => 'nullable|string|max:255',
            'stock_qty' => 'nullable|integer|min:0',
            'stock_alert_threshold' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'string|exists:categories,id',
        ];
    }
}
