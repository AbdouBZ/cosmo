<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductionRun extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'product_id', 'lot_number', 'batch_kg', 'units_produced', 'cartons_produced',
        'production_date', 'status', 'actual_yield_pct', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'batch_kg' => 'decimal:3',
            'units_produced' => 'integer',
            'cartons_produced' => 'integer',
            'production_date' => 'date',
            'actual_yield_pct' => 'decimal:2',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function rawMaterials(): HasMany
    {
        return $this->hasMany(ProductionRunRawMaterial::class);
    }
}
