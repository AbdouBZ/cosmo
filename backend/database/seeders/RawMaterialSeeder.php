<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\RawMaterial;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class RawMaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            ['id' => 'b0000001-0000-0000-0000-000000000001', 'name' => 'Texapon N 70', 'category_slug' => 'tensioactif', 'unit' => 'kg', 'price_per_kg' => 480, 'supplier_id' => 'a0000001-0000-0000-0000-000000000001'],
            ['id' => 'b0000001-0000-0000-0000-000000000002', 'name' => 'COD', 'category_slug' => 'tensioactif', 'unit' => 'kg', 'price_per_kg' => 550, 'supplier_id' => 'a0000001-0000-0000-0000-000000000001'],
            ['id' => 'b0000001-0000-0000-0000-000000000003', 'name' => 'Déhithon B30', 'category_slug' => 'tensioactif', 'unit' => 'kg', 'price_per_kg' => 380, 'supplier_id' => 'a0000001-0000-0000-0000-000000000001'],
            ['id' => 'b0000001-0000-0000-0000-000000000004', 'name' => 'Glycérine', 'category_slug' => 'additif', 'unit' => 'kg', 'price_per_kg' => 600, 'supplier_id' => 'a0000001-0000-0000-0000-000000000001'],
            ['id' => 'b0000001-0000-0000-0000-000000000005', 'name' => 'Poly Hold', 'category_slug' => 'additif', 'unit' => 'kg', 'price_per_kg' => 2200],
            ['id' => 'b0000001-0000-0000-0000-000000000006', 'name' => 'Déhiquart 701', 'category_slug' => 'tensioactif', 'unit' => 'kg', 'price_per_kg' => 480, 'supplier_id' => 'a0000001-0000-0000-0000-000000000001'],
            ['id' => 'b0000001-0000-0000-0000-000000000007', 'name' => 'Colorant', 'category_slug' => 'additif', 'unit' => 'kg', 'price_per_kg' => 3000],
            ['id' => 'b0000001-0000-0000-0000-000000000008', 'name' => 'Katon CG', 'category_slug' => 'conservateur', 'unit' => 'kg', 'price_per_kg' => 2500, 'supplier_id' => 'a0000001-0000-0000-0000-000000000001'],
            ['id' => 'b0000001-0000-0000-0000-000000000009', 'name' => 'Vitamine B5', 'category_slug' => 'actif', 'unit' => 'kg', 'price_per_kg' => 7000.0084],
            ['id' => 'b0000001-0000-0000-0000-000000000010', 'name' => 'Parfum Shampoing', 'category_slug' => 'parfum', 'unit' => 'kg', 'price_per_kg' => 3500, 'supplier_id' => 'a0000001-0000-0000-0000-000000000003'],
            ['id' => 'b0000001-0000-0000-0000-000000000011', 'name' => 'Sel', 'category_slug' => 'additif', 'unit' => 'kg', 'price_per_kg' => 25],
            ['id' => 'b0000001-0000-0000-0000-000000000012', 'name' => 'Eau', 'category_slug' => 'solvant', 'unit' => 'kg', 'price_per_kg' => 5],
            ['id' => 'b0000001-0000-0000-0000-000000000013', 'name' => 'EDTA', 'category_slug' => 'conservateur', 'unit' => 'kg', 'price_per_kg' => 1500, 'supplier_id' => 'a0000001-0000-0000-0000-000000000001'],
            ['id' => 'b0000001-0000-0000-0000-000000000014', 'name' => 'Parfum Eau de Cologne', 'category_slug' => 'parfum', 'unit' => 'kg', 'price_per_kg' => 2500, 'supplier_id' => 'a0000001-0000-0000-0000-000000000003'],
            ['id' => 'b0000001-0000-0000-0000-000000000015', 'name' => 'Solubilisant', 'category_slug' => 'additif', 'unit' => 'kg', 'price_per_kg' => 950, 'supplier_id' => 'a0000001-0000-0000-0000-000000000001'],
            ['id' => 'b0000001-0000-0000-0000-000000000016', 'name' => 'Propylène Glucole', 'category_slug' => 'solvant', 'unit' => 'kg', 'price_per_kg' => 600],
            ['id' => 'b0000001-0000-0000-0000-000000000017', 'name' => 'Colorant Eau Cologne', 'category_slug' => 'additif', 'unit' => 'kg', 'price_per_kg' => 6000],
            ['id' => 'b0000001-0000-0000-0000-000000000018', 'name' => 'Net(o)', 'category_slug' => 'additif', 'unit' => 'kg', 'price_per_kg' => 850, 'supplier_id' => 'a0000001-0000-0000-0000-000000000001'],
            ['id' => 'b0000001-0000-0000-0000-000000000019', 'name' => 'Acide Stéarique Triple Pression', 'category_slug' => 'additif', 'unit' => 'kg', 'price_per_kg' => 550],
            ['id' => 'b0000001-0000-0000-0000-000000000020', 'name' => 'Gélifiant TEA', 'category_slug' => 'additif', 'unit' => 'kg', 'price_per_kg' => 600],
            ['id' => 'b0000001-0000-0000-0000-000000000021', 'name' => 'Parfum Lait', 'category_slug' => 'parfum', 'unit' => 'kg', 'price_per_kg' => 3800, 'supplier_id' => 'a0000001-0000-0000-0000-000000000003'],
            ['id' => 'b0000001-0000-0000-0000-000000000022', 'name' => 'Emulgine B1', 'category_slug' => 'tensioactif', 'unit' => 'kg', 'price_per_kg' => 800, 'supplier_id' => 'a0000001-0000-0000-0000-000000000001'],
            ['id' => 'b0000001-0000-0000-0000-000000000023', 'name' => 'Alontoine', 'category_slug' => 'actif', 'unit' => 'kg', 'price_per_kg' => 1800, 'supplier_id' => 'a0000001-0000-0000-0000-000000000001'],
            ['id' => 'b0000001-0000-0000-0000-000000000024', 'name' => 'Cataliseur Urée', 'category_slug' => 'additif', 'unit' => 'kg', 'price_per_kg' => 1200],
            ['id' => 'b0000001-0000-0000-0000-000000000025', 'name' => 'Huile d\'Amande Douce', 'category_slug' => 'huile_vegetale', 'unit' => 'kg', 'price_per_kg' => 1100],
            ['id' => 'b0000001-0000-0000-0000-000000000026', 'name' => 'Beurre de Karité', 'category_slug' => 'beurre', 'unit' => 'kg', 'price_per_kg' => 1500],
            ['id' => 'b0000001-0000-0000-0000-000000000027', 'name' => 'Huile de Vaseline', 'category_slug' => 'huile_vegetale', 'unit' => 'kg', 'price_per_kg' => 400],
            ['id' => 'b0000001-0000-0000-0000-000000000028', 'name' => 'Savon', 'category_slug' => 'additif', 'unit' => 'kg', 'price_per_kg' => 44],
            ['id' => 'b0000001-0000-0000-0000-000000000029', 'name' => 'Talc', 'category_slug' => 'poudre', 'unit' => 'kg', 'price_per_kg' => 140],
            ['id' => 'b0000001-0000-0000-0000-000000000030', 'name' => 'Alcool', 'category_slug' => 'solvant', 'unit' => 'kg', 'price_per_kg' => 900],
            ['id' => 'b0000001-0000-0000-0000-000000000031', 'name' => 'Camphre', 'category_slug' => 'actif', 'unit' => 'kg', 'price_per_kg' => 6597],
            ['id' => 'b0000001-0000-0000-0000-000000000032', 'name' => 'Menthol', 'category_slug' => 'actif', 'unit' => 'kg', 'price_per_kg' => 10785],
            ['id' => 'b0000001-0000-0000-0000-000000000033', 'name' => 'Huile d\'Eucalyptus', 'category_slug' => 'huile_vegetale', 'unit' => 'kg', 'price_per_kg' => 8707],
            ['id' => 'b0000001-0000-0000-0000-000000000034', 'name' => 'Thymol', 'category_slug' => 'actif', 'unit' => 'kg', 'price_per_kg' => 15530],
            ['id' => 'b0000001-0000-0000-0000-000000000035', 'name' => 'Salicymite de Méthyl', 'category_slug' => 'actif', 'unit' => 'kg', 'price_per_kg' => 3500],
            ['id' => 'b0000001-0000-0000-0000-000000000036', 'name' => 'IPM', 'category_slug' => 'additif', 'unit' => 'kg', 'price_per_kg' => 2300],
            ['id' => 'b0000001-0000-0000-0000-000000000037', 'name' => 'Vitamine E', 'category_slug' => 'actif', 'unit' => 'kg', 'price_per_kg' => 9000],
            ['id' => 'b0000001-0000-0000-0000-000000000038', 'name' => 'Huile de Ricin', 'category_slug' => 'huile_vegetale', 'unit' => 'kg', 'price_per_kg' => 1000],
            ['id' => 'b0000001-0000-0000-0000-000000000039', 'name' => 'Huile de Coco', 'category_slug' => 'huile_vegetale', 'unit' => 'kg', 'price_per_kg' => 2000],
            ['id' => 'b0000001-0000-0000-0000-000000000040', 'name' => 'Kathon CG', 'category_slug' => 'conservateur', 'unit' => 'kg', 'price_per_kg' => 2500],
        ];

        $catBySlug = Category::pluck('id', 'slug');

        foreach ($materials as $material) {
            $catSlug = $material['category_slug'] ?? null;
            unset($material['category_slug']);
            $rm = RawMaterial::create($material);
            if ($catSlug && isset($catBySlug[$catSlug])) {
                $rm->categories()->attach($catBySlug[$catSlug]);
            }
        }

        $kgUnit = Unit::where('symbol', 'kg')->first();
        if ($kgUnit) {
            RawMaterial::query()->update(['unit_id' => $kgUnit->id]);
        }
    }
}