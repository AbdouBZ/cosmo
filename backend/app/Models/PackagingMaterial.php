<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PackagingMaterial extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name', 'type', 'volume_ml', 'unit_price', 'unit_price_ikhlas',
        'carton_qty', 'carton_price', 'carton_price_ikhlas',
        'dimensions', 'stock_qty', 'stock_alert_threshold', 'notes', 'is_active',
    ];

    public function categories(): MorphToMany
    {
        return $this->morphToMany(Category::class, 'categorizable');
    }

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:4',
            'unit_price_ikhlas' => 'decimal:4',
            'carton_price' => 'decimal:4',
            'carton_price_ikhlas' => 'decimal:4',
            'stock_qty' => 'integer',
            'stock_alert_threshold' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function productPackagingConfigs(): HasMany
    {
        return $this->hasMany(ProductPackagingConfig::class);
    }
}
