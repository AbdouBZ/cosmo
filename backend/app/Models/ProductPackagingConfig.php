<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPackagingConfig extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'product_id', 'packaging_material_id', 'role', 'quantity', 'cost_per_unit',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
            'cost_per_unit' => 'decimal:6',
        ];
    }

    protected $appends = ['packaging_material_name'];

    public function getPackagingMaterialNameAttribute(): ?string
    {
        return $this->packagingMaterial?->name;
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function packagingMaterial(): BelongsTo
    {
        return $this->belongsTo(PackagingMaterial::class);
    }
}
