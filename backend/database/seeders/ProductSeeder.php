<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCost;
use App\Models\ProductFormula;
use App\Models\ProductPackagingConfig;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // === SHAMPOING 280ml ===
        $shamp280 = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000001',
            'name' => 'Shampoing 280ml',
            'category' => 'shampoing',
            'volume_ml' => 280,
            'units_per_carton' => 24,
            'selling_price_retail' => 75.00,
            'selling_price_wholesale' => 86.25,
            'selling_price_carton' => 1800.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 100,
            'unit_weight_g' => 280,
        ]);
        $this->createShampooFormulas($shamp280->id, 280);
        $this->createShampooPackaging($shamp280->id, 280);

        // === SHAMPOING 185ml ===
        $shamp185 = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000002',
            'name' => 'Shampoing 185ml',
            'category' => 'shampoing',
            'volume_ml' => 185,
            'units_per_carton' => 24,
            'selling_price_retail' => 65.00,
            'selling_price_wholesale' => 74.75,
            'selling_price_carton' => 1560.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 100,
            'unit_weight_g' => 185,
        ]);
        $this->createShampooFormulas($shamp185->id, 185);
        $this->createShampooPackaging($shamp185->id, 185);

        // === SHAMPOING 780ml ===
        $shamp780 = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000003',
            'name' => 'Shampoing 780ml',
            'category' => 'shampoing',
            'volume_ml' => 780,
            'units_per_carton' => 12,
            'selling_price_retail' => 165.00,
            'selling_price_wholesale' => 189.75,
            'selling_price_carton' => 1980.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 100,
            'unit_weight_g' => 780,
        ]);
        $this->createShampooFormulas($shamp780->id, 780);
        $this->createShampooPackaging($shamp780->id, 780);

        // === EAU DE COLOGNE 280ml ===
        $ec280 = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000004',
            'name' => 'Eau de Cologne 280ml',
            'category' => 'eau_cologne',
            'volume_ml' => 280,
            'units_per_carton' => 24,
            'selling_price_retail' => 75.00,
            'selling_price_wholesale' => 86.25,
            'selling_price_carton' => 1800.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 100,
            'unit_weight_g' => 280,
        ]);
        $this->createEauCologneFormulas($ec280->id, 280);
        $this->createEauColognePackaging($ec280->id, 280);

        // === EAU DE COLOGNE 185ml ===
        $ec185 = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000005',
            'name' => 'Eau de Cologne 185ml',
            'category' => 'eau_cologne',
            'volume_ml' => 185,
            'units_per_carton' => 24,
            'selling_price_retail' => 65.00,
            'selling_price_wholesale' => 74.75,
            'selling_price_carton' => 1560.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 100,
            'unit_weight_g' => 185,
        ]);
        $this->createEauCologneFormulas($ec185->id, 185);
        $this->createEauColognePackaging($ec185->id, 185);

        // === LAIT 280ml ===
        $lait280 = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000006',
            'name' => 'Lait Nettoyant 280ml',
            'category' => 'lait',
            'volume_ml' => 280,
            'units_per_carton' => 24,
            'selling_price_retail' => 75.00,
            'selling_price_wholesale' => 86.25,
            'selling_price_carton' => 1800.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 100,
            'unit_weight_g' => 280,
        ]);
        $this->createLaitFormulas($lait280->id, 280);
        $this->createLaitPackaging($lait280->id, 280);

        // === LAIT 185ml ===
        $lait185 = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000007',
            'name' => 'Lait Nettoyant 185ml',
            'category' => 'lait',
            'volume_ml' => 185,
            'units_per_carton' => 24,
            'selling_price_retail' => 65.00,
            'selling_price_wholesale' => 74.75,
            'selling_price_carton' => 1560.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 100,
            'unit_weight_g' => 185,
        ]);
        $this->createLaitFormulas($lait185->id, 185);
        $this->createLaitPackaging($lait185->id, 185);

        // === SAVON ===
        $savon = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000008',
            'name' => 'Savon 85g',
            'category' => 'savon',
            'volume_ml' => null,
            'units_per_carton' => 48,
            'selling_price_retail' => 65.00,
            'selling_price_wholesale' => 74.75,
            'selling_price_carton' => 3120.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 100,
            'unit_weight_g' => 200,
        ]);
        ProductFormula::create(['product_id' => $savon->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000028', 'percentage' => 100.0000]);

        // === TALC ROND ===
        $talcRond = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000009',
            'name' => 'Talc Rond 100g',
            'category' => 'talc',
            'volume_ml' => null,
            'units_per_carton' => 24,
            'selling_price_retail' => 58.00,
            'selling_price_wholesale' => 66.70,
            'selling_price_carton' => 1656.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 50,
            'unit_weight_g' => 100,
        ]);
        ProductFormula::create(['product_id' => $talcRond->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000029', 'percentage' => 99.0000]);
        ProductFormula::create(['product_id' => $talcRond->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000021', 'percentage' => 0.1000]);
        ProductFormula::create(['product_id' => $talcRond->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000016', 'percentage' => 0.1000]);

        // === TALC PLAT ===
        $talcPlat = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000010',
            'name' => 'Talc Plat 100g',
            'category' => 'talc',
            'volume_ml' => null,
            'units_per_carton' => 24,
            'selling_price_retail' => 69.00,
            'selling_price_wholesale' => 79.35,
            'selling_price_carton' => 1392.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 50,
            'unit_weight_g' => 100,
        ]);
        ProductFormula::create(['product_id' => $talcPlat->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000029', 'percentage' => 99.7000]);
        ProductFormula::create(['product_id' => $talcPlat->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000021', 'percentage' => 0.0500]);
        ProductFormula::create(['product_id' => $talcPlat->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000030', 'percentage' => 0.0100]);
        ProductFormula::create(['product_id' => $talcPlat->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000016', 'percentage' => 0.0500]);

        // === COFFRET 3 PCS ===
        $coffret3 = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000011',
            'name' => 'Coffret 3 Pcs',
            'category' => 'coffret',
            'volume_ml' => null,
            'units_per_carton' => 12,
            'selling_price_retail' => 250.00,
            'selling_price_wholesale' => 287.50,
            'selling_price_carton' => 3000.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 100,
            'unit_weight_g' => null,
            'units_per_batch' => 1,
        ]);


        // === COFFRET 5 PCS ===
        $coffret5 = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000012',
            'name' => 'Coffret 5 Pcs',
            'category' => 'coffret',
            'volume_ml' => null,
            'units_per_carton' => 12,
            'selling_price_retail' => 500.00,
            'selling_price_wholesale' => 575.00,
            'selling_price_carton' => 6000.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 100,
            'unit_weight_g' => null,
            'units_per_batch' => 1,
        ]);


        // === POCHETTE 3 PCS ===
        $pochette3 = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000013',
            'name' => 'Pochette 3 Pcs',
            'category' => 'coffret',
            'volume_ml' => null,
            'units_per_carton' => 16,
            'selling_price_retail' => 250.00,
            'selling_price_wholesale' => 287.50,
            'selling_price_carton' => 4000.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 100,
            'unit_weight_g' => null,
            'units_per_batch' => 1,
        ]);


        // === COFFRET BINOIR 5 PCS ===
        $binoir = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000014',
            'name' => 'Coffret Binoir 5 Pcs',
            'category' => 'coffret',
            'volume_ml' => null,
            'units_per_carton' => 12,
            'selling_price_retail' => 480.00,
            'selling_price_wholesale' => 552.00,
            'selling_price_carton' => 5760.00,
            'overhead_rate' => 0.0450,
            'batch_weight_kg' => 100,
            'unit_weight_g' => null,
            'units_per_batch' => 1,
        ]);


        // === HUILE CHAUFFANTE 1L ===
        $huileCh = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000015',
            'name' => 'Huile Chauffante 1L',
            'category' => 'huile',
            'volume_ml' => 1000,
            'units_per_carton' => 12,
            'selling_price_retail' => 2540.65,
            'selling_price_wholesale' => 2921.75,
            'selling_price_carton' => 30487.80,
            'overhead_rate' => 0.1000,
            'batch_weight_kg' => 100,
            'unit_weight_g' => 1000,
        ]);
        ProductFormula::create(['product_id' => $huileCh->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000027', 'percentage' => 77.0000]);
        ProductFormula::create(['product_id' => $huileCh->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000031', 'percentage' => 5.0000]);
        ProductFormula::create(['product_id' => $huileCh->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000032', 'percentage' => 5.0000]);
        ProductFormula::create(['product_id' => $huileCh->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000033', 'percentage' => 1.5000]);
        ProductFormula::create(['product_id' => $huileCh->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000034', 'percentage' => 1.5000]);
        ProductFormula::create(['product_id' => $huileCh->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000035', 'percentage' => 1.5000]);
        ProductFormula::create(['product_id' => $huileCh->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000036', 'percentage' => 8.5000]);

        // === HUILE CHEVEUX 1L ===
        $huileCv = Product::create([
            'id' => 'd0000001-0000-0000-0000-000000000016',
            'name' => 'Huile Cheveux 1L',
            'category' => 'huile',
            'volume_ml' => 1000,
            'units_per_carton' => 12,
            'selling_price_retail' => 774.19,
            'selling_price_wholesale' => 890.32,
            'selling_price_carton' => 9290.28,
            'overhead_rate' => 0.1000,
            'batch_weight_kg' => 100,
            'unit_weight_g' => 1000,
        ]);
        ProductFormula::create(['product_id' => $huileCv->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000027', 'percentage' => 88.0000]);
        ProductFormula::create(['product_id' => $huileCv->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000036', 'percentage' => 10.0000]);
        ProductFormula::create(['product_id' => $huileCv->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000038', 'percentage' => 1.0000]);
        ProductFormula::create(['product_id' => $huileCv->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000025', 'percentage' => 0.5000]);
        ProductFormula::create(['product_id' => $huileCv->id, 'raw_material_id' => 'b0000001-0000-0000-0000-000000000039', 'percentage' => 0.5000]);

        $categories = Category::pluck('id', 'slug');
        Product::chunk(100, function ($products) use ($categories) {
            foreach ($products as $p) {
                if ($p->category && isset($categories[$p->category])) {
                    $p->categories()->attach($categories[$p->category]);
                }
            }
        });
    }

    private function createShampooFormulas(string $productId, int $ml): void
    {
        $formulas = [
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000001', 'percentage' => 10.0000],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000002', 'percentage' => 1.5000],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000003', 'percentage' => 2.5000],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000004', 'percentage' => 0.5000],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000006', 'percentage' => 0.2500],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000007', 'percentage' => 0.0010],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000008', 'percentage' => 0.0800],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000010', 'percentage' => 0.2000],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000011', 'percentage' => 2.5000],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000013', 'percentage' => 0.0400],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000012', 'percentage' => 82.4290],
        ];
        foreach ($formulas as $f) {
            ProductFormula::create(array_merge($f, ['product_id' => $productId]));
        }
    }

    private function createEauCologneFormulas(string $productId, int $ml): void
    {
        $pct = ($ml === 280) ? 0.8000 : 0.9000;
        $formulas = [
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000014', 'percentage' => $pct],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000015', 'percentage' => 1.5000],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000016', 'percentage' => 0.2500],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000004', 'percentage' => 0.2000],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000008', 'percentage' => 0.0800],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000017', 'percentage' => 0.0100],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000030', 'percentage' => 0.2500],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000012', 'percentage' => ($ml === 280) ? 96.9100 : 96.8100],
        ];
        foreach ($formulas as $f) {
            ProductFormula::create(array_merge($f, ['product_id' => $productId]));
        }
    }

    private function createLaitFormulas(string $productId, int $ml): void
    {
        $formulas = [
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000018', 'percentage' => 1.5000],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000019', 'percentage' => 3.0000],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000020', 'percentage' => 0.2700],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000021', 'percentage' => 0.2000],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000022', 'percentage' => 0.7500],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000023', 'percentage' => 0.0200],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000024', 'percentage' => 0.0200],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000004', 'percentage' => 0.2500],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000025', 'percentage' => 0.2500],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000026', 'percentage' => 0.1000],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000027', 'percentage' => 2.5000],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000008', 'percentage' => 0.0800],
            ['raw_material_id' => 'b0000001-0000-0000-0000-000000000012', 'percentage' => 91.0600],
        ];
        foreach ($formulas as $f) {
            ProductFormula::create(array_merge($f, ['product_id' => $productId]));
        }
    }

    private function createShampooPackaging(string $productId, int $ml): void
    {
        if ($ml === 185) {
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000002', 'role' => 'primary_container', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000010', 'role' => 'cap', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000020', 'role' => 'label', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000040', 'role' => 'carton', 'quantity' => 1/24]);
        } elseif ($ml === 280) {
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000004', 'role' => 'primary_container', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000011', 'role' => 'cap', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000023', 'role' => 'label', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000041', 'role' => 'carton', 'quantity' => 1/24]);
        } else {
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000005', 'role' => 'primary_container', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000012', 'role' => 'cap', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000026', 'role' => 'label', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000042', 'role' => 'carton', 'quantity' => 1/12]);
        }
    }

    private function createEauColognePackaging(string $productId, int $ml): void
    {
        if ($ml === 185) {
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000002', 'role' => 'primary_container', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000013', 'role' => 'accessory', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000021', 'role' => 'label', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000040', 'role' => 'carton', 'quantity' => 1/24]);
        } else {
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000004', 'role' => 'primary_container', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000013', 'role' => 'accessory', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000024', 'role' => 'label', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000041', 'role' => 'carton', 'quantity' => 1/24]);
        }
    }

    private function createLaitPackaging(string $productId, int $ml): void
    {
        if ($ml === 185) {
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000002', 'role' => 'primary_container', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000010', 'role' => 'cap', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000022', 'role' => 'label', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000040', 'role' => 'carton', 'quantity' => 1/24]);
        } else {
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000004', 'role' => 'primary_container', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000011', 'role' => 'cap', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000025', 'role' => 'label', 'quantity' => 1]);
            ProductPackagingConfig::create(['product_id' => $productId, 'packaging_material_id' => 'c0000001-0000-0000-0000-000000000041', 'role' => 'carton', 'quantity' => 1/24]);
        }
    }
}
