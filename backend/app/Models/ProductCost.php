<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCost extends Model
{
    use HasFactory, HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'product_id', 'computed_at', 'raw_material_cost', 'overhead_rate', 'overhead_amount',
        'packaging_cost', 'preparation_cost', 'filling_cost', 'welding_cost', 'packing_cost',
        'labor_cost', 'energy_cost', 'transport_cost', 'other_costs',
        'total_cost', 'margin_retail_pct', 'margin_wholesale_pct', 'margin_carton_pct',
        'selling_price_retail_snapshot', 'selling_price_wholesale_snapshot',
        'selling_price_carton_snapshot', 'trigger',
    ];

    protected function casts(): array
    {
        return [
            'computed_at' => 'datetime',
            'raw_material_cost' => 'decimal:4',
            'overhead_rate' => 'decimal:4',
            'overhead_amount' => 'decimal:4',
            'packaging_cost' => 'decimal:4',
            'preparation_cost' => 'decimal:4',
            'filling_cost' => 'decimal:4',
            'welding_cost' => 'decimal:4',
            'packing_cost' => 'decimal:4',
            'labor_cost' => 'decimal:4',
            'energy_cost' => 'decimal:4',
            'transport_cost' => 'decimal:4',
            'other_costs' => 'decimal:4',
            'total_cost' => 'decimal:4',
            'margin_retail_pct' => 'decimal:4',
            'margin_wholesale_pct' => 'decimal:4',
            'margin_carton_pct' => 'decimal:4',
            'selling_price_retail_snapshot' => 'decimal:4',
            'selling_price_wholesale_snapshot' => 'decimal:4',
            'selling_price_carton_snapshot' => 'decimal:4',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
