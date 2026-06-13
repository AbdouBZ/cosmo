<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Category extends Model
{
    use HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name', 'slug', 'description', 'is_active',
    ];

    public function products(): MorphToMany
    {
        return $this->morphedByMany(Product::class, 'categorizable');
    }

    public function rawMaterials(): MorphToMany
    {
        return $this->morphedByMany(RawMaterial::class, 'categorizable');
    }

    public function packagingMaterials(): MorphToMany
    {
        return $this->morphedByMany(PackagingMaterial::class, 'categorizable');
    }
}
