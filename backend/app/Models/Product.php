<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name', 'category', 'volume_ml', 'units_per_carton',
        'selling_price_retail', 'selling_price_wholesale', 'selling_price_carton',
        'overhead_rate', 'stock_qty', 'stock_alert_threshold', 'is_active', 'notes',
        'batch_weight_kg', 'unit_weight_g', 'units_per_batch',
        'preparation_cost', 'filling_cost', 'welding_cost', 'packing_cost',
        'energy_cost', 'labor_cost', 'transport_cost', 'other_costs',
    ];

    protected function casts(): array
    {
        return [
            'selling_price_retail' => 'decimal:4',
            'selling_price_wholesale' => 'decimal:4',
            'selling_price_carton' => 'decimal:4',
            'overhead_rate' => 'decimal:4',
            'batch_weight_kg' => 'decimal:3',
            'unit_weight_g' => 'decimal:2',
            'is_active' => 'boolean',
            'preparation_cost' => 'decimal:4',
            'filling_cost' => 'decimal:4',
            'welding_cost' => 'decimal:4',
            'packing_cost' => 'decimal:4',
            'energy_cost' => 'decimal:4',
            'labor_cost' => 'decimal:4',
            'transport_cost' => 'decimal:4',
            'other_costs' => 'decimal:4',
        ];
    }

    public function formulas(): HasMany
    {
        return $this->hasMany(ProductFormula::class);
    }

    public function packagingConfigs(): HasMany
    {
        return $this->hasMany(ProductPackagingConfig::class);
    }

    public function costs(): HasMany
    {
        return $this->hasMany(ProductCost::class);
    }

    public function categories(): MorphToMany
    {
        return $this->morphToMany(Category::class, 'categorizable');
    }

    public function productionRuns(): HasMany
    {
        return $this->hasMany(ProductionRun::class);
    }
}
