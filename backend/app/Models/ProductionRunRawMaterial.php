<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionRunRawMaterial extends Model
{
    use HasFactory, HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'production_run_id', 'raw_material_id',
        'planned_quantity_kg', 'actual_quantity_kg',
        'unit_cost_at_planning', 'unit_cost_at_execution',
    ];

    protected function casts(): array
    {
        return [
            'planned_quantity_kg' => 'decimal:4',
            'actual_quantity_kg' => 'decimal:4',
            'unit_cost_at_planning' => 'decimal:4',
            'unit_cost_at_execution' => 'decimal:4',
        ];
    }

    public function productionRun(): BelongsTo
    {
        return $this->belongsTo(ProductionRun::class);
    }

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }
}
