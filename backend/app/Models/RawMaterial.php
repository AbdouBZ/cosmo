<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RawMaterial extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name', 'category', 'unit', 'unit_id', 'price_per_kg', 'supplier_id',
        'stock_qty', 'stock_alert_threshold', 'notes', 'is_active',
    ];

    public function unitRelation(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function categories(): MorphToMany
    {
        return $this->morphToMany(Category::class, 'categorizable');
    }

    protected function casts(): array
    {
        return [
            'price_per_kg' => 'decimal:4',
            'stock_qty' => 'decimal:3',
            'stock_alert_threshold' => 'decimal:3',
            'is_active' => 'boolean',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function priceHistories(): HasMany
    {
        return $this->hasMany(RawMaterialPriceHistory::class);
    }

    public function productFormulas(): HasMany
    {
        return $this->hasMany(ProductFormula::class);
    }
}
