<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\PackagingMaterial;
use Illuminate\Database\Seeder;

class PackagingMaterialSeeder extends Seeder
{
    public function run(): void
    {
        $typeToCatSlug = [
            'bottle' => 'flacon',
            'cap' => 'bouchon',
            'label' => 'etiquette',
            'box' => 'carton',
            'carton_box' => 'carton',
            'bag' => 'sac',
            'accessory' => 'accessoire',
            'other' => 'accessoire',
        ];

        $catBySlug = Category::pluck('id', 'slug');

        $items = [
            // Bottles
            ['id' => 'c0000001-0000-0000-0000-000000000001', 'name' => 'Flacon 185 opaque', 'type' => 'bottle', 'volume_ml' => 185, 'unit_price' => 11.50, 'unit_price_ikhlas' => null, 'carton_qty' => 100],
            ['id' => 'c0000001-0000-0000-0000-000000000002', 'name' => 'Flacon 185 PET', 'type' => 'bottle', 'volume_ml' => 185, 'unit_price' => 10.50, 'unit_price_ikhlas' => null, 'carton_qty' => 100],
            ['id' => 'c0000001-0000-0000-0000-000000000003', 'name' => 'Flacon 280 opaque', 'type' => 'bottle', 'volume_ml' => 280, 'unit_price' => 12.01, 'unit_price_ikhlas' => null, 'carton_qty' => 100],
            ['id' => 'c0000001-0000-0000-0000-000000000004', 'name' => 'Flacon 280 PET', 'type' => 'bottle', 'volume_ml' => 280, 'unit_price' => 11.51, 'unit_price_ikhlas' => null, 'carton_qty' => 100],
            ['id' => 'c0000001-0000-0000-0000-000000000005', 'name' => 'Flacon 780', 'type' => 'bottle', 'volume_ml' => 780, 'unit_price' => 12.00, 'unit_price_ikhlas' => null, 'carton_qty' => 50],
            ['id' => 'c0000001-0000-0000-0000-000000000006', 'name' => 'Flacon PEHD Crème 1L', 'type' => 'bottle', 'volume_ml' => 1000, 'unit_price' => 33.80, 'carton_qty' => 12],
            // Caps
            ['id' => 'c0000001-0000-0000-0000-000000000010', 'name' => 'Bouchon 185', 'type' => 'cap', 'unit_price' => 2.59, 'carton_qty' => 500],
            ['id' => 'c0000001-0000-0000-0000-000000000011', 'name' => 'Bouchon 280', 'type' => 'cap', 'unit_price' => 3.01, 'carton_qty' => 500],
            ['id' => 'c0000001-0000-0000-0000-000000000012', 'name' => 'Bouchon 780', 'type' => 'cap', 'unit_price' => 2.51, 'carton_qty' => 300],
            ['id' => 'c0000001-0000-0000-0000-000000000013', 'name' => 'Vapo (atomiseur)', 'type' => 'accessory', 'unit_price' => 12.50, 'carton_qty' => 100],
            // Labels
            ['id' => 'c0000001-0000-0000-0000-000000000020', 'name' => 'Étiquette Flacon 185 Shampoing', 'type' => 'label', 'unit_price' => 4.10],
            ['id' => 'c0000001-0000-0000-0000-000000000021', 'name' => 'Étiquette Flacon 185 Eau de Cologne', 'type' => 'label', 'unit_price' => 4.10],
            ['id' => 'c0000001-0000-0000-0000-000000000022', 'name' => 'Étiquette Flacon 185 Lait', 'type' => 'label', 'unit_price' => 3.80],
            ['id' => 'c0000001-0000-0000-0000-000000000023', 'name' => 'Étiquette Flacon 280 Shampoing', 'type' => 'label', 'unit_price' => 6.43],
            ['id' => 'c0000001-0000-0000-0000-000000000024', 'name' => 'Étiquette Flacon 280 Eau de Cologne', 'type' => 'label', 'unit_price' => 4.00],
            ['id' => 'c0000001-0000-0000-0000-000000000025', 'name' => 'Étiquette Flacon 280 Lait', 'type' => 'label', 'unit_price' => 3.65],
            ['id' => 'c0000001-0000-0000-0000-000000000026', 'name' => 'Étiquette Flacon 780', 'type' => 'label', 'unit_price' => 4.80],
            // Boxes
            ['id' => 'c0000001-0000-0000-0000-000000000030', 'name' => 'Boîte Coffret 5 Pcs', 'type' => 'box', 'unit_price' => 107.00],
            ['id' => 'c0000001-0000-0000-0000-000000000031', 'name' => 'Boîte Coffret 3 Pcs', 'type' => 'box', 'unit_price' => 60.00],
            ['id' => 'c0000001-0000-0000-0000-000000000032', 'name' => 'Boîte Savon', 'type' => 'box', 'unit_price' => 7.40],
            ['id' => 'c0000001-0000-0000-0000-000000000033', 'name' => 'Pochhette 3 Pcs', 'type' => 'box', 'unit_price' => 62.50],
            // Cartons
            ['id' => 'c0000001-0000-0000-0000-000000000040', 'name' => 'Carton Flacon 185', 'type' => 'carton_box', 'unit_price' => 40.00, 'carton_price' => 40.00, 'carton_price_ikhlas' => 46.00, 'dimensions' => '27X21X17'],
            ['id' => 'c0000001-0000-0000-0000-000000000041', 'name' => 'Carton Flacon 280', 'type' => 'carton_box', 'unit_price' => 52.00, 'carton_price' => 52.00, 'carton_price_ikhlas' => 64.47, 'dimensions' => '32X24,5X18'],
            ['id' => 'c0000001-0000-0000-0000-000000000042', 'name' => 'Carton Flacon 780', 'type' => 'carton_box', 'unit_price' => 50.76, 'carton_price' => 50.76, 'carton_price_ikhlas' => 58.89, 'dimensions' => '26X23X28,6'],
            ['id' => 'c0000001-0000-0000-0000-000000000043', 'name' => 'Carton Talc', 'type' => 'carton_box', 'unit_price' => 46.45, 'carton_price_ikhlas' => 132.00, 'dimensions' => '35,5X24X14,3'],
            ['id' => 'c0000001-0000-0000-0000-000000000044', 'name' => 'Carton Coffret 5 Pcs', 'type' => 'carton_box', 'unit_price' => 120.00, 'carton_price' => 120.00, 'carton_price_ikhlas' => 75.00, 'dimensions' => '62,5X36X26'],
            ['id' => 'c0000001-0000-0000-0000-000000000045', 'name' => 'Carton Coffret 3 Pcs', 'type' => 'carton_box', 'unit_price' => 72.75, 'carton_price' => 72.75, 'carton_price_ikhlas' => 47.43, 'dimensions' => '39X23,5X37,5'],
            ['id' => 'c0000001-0000-0000-0000-000000000046', 'name' => 'Carton Pochhette 3 Pcs', 'type' => 'carton_box', 'unit_price' => 67.50, 'carton_price_ikhlas' => 72.30, 'dimensions' => '40,5X28X17,5'],
            ['id' => 'c0000001-0000-0000-0000-000000000047', 'name' => 'Carton Savon', 'type' => 'carton_box', 'unit_price' => 6.50, 'carton_price_ikhlas' => 72.30],
            // Talc pots
            ['id' => 'c0000001-0000-0000-0000-000000000050', 'name' => 'Pot Talc 2ème Forme', 'type' => 'bottle', 'unit_price' => 11.50],
            ['id' => 'c0000001-0000-0000-0000-000000000051', 'name' => 'Pot Talc 3ème Forme', 'type' => 'bottle', 'unit_price' => 15.50],
            ['id' => 'c0000001-0000-0000-0000-000000000052', 'name' => 'Couvert Pot Talc', 'type' => 'cap', 'unit_price' => 8.00],
            ['id' => 'c0000001-0000-0000-0000-000000000053', 'name' => 'Pot Talc Plat', 'type' => 'bottle', 'unit_price' => 15.00],
            ['id' => 'c0000001-0000-0000-0000-000000000054', 'name' => 'Couvert Pot Talc 2ème', 'type' => 'cap', 'unit_price' => 3.50],
            // Accessories
            ['id' => 'c0000001-0000-0000-0000-000000000060', 'name' => 'Cordon 3 Pcs', 'type' => 'accessory', 'unit_price' => 2.50],
            ['id' => 'c0000001-0000-0000-0000-000000000061', 'name' => 'Fixateur 3 Pcs', 'type' => 'accessory', 'unit_price' => 6.00],
            ['id' => 'c0000001-0000-0000-0000-000000000062', 'name' => 'Serviette', 'type' => 'accessory', 'unit_price' => 75.00],
            ['id' => 'c0000001-0000-0000-0000-000000000063', 'name' => 'Binoir', 'type' => 'accessory', 'unit_price' => 90.00],
            ['id' => 'c0000001-0000-0000-0000-000000000064', 'name' => 'Plastique 5 Pcs', 'type' => 'bag', 'unit_price' => 45.00],
            // Other
            ['id' => 'c0000001-0000-0000-0000-000000000070', 'name' => 'Étiquette Carton 185', 'type' => 'label', 'unit_price' => 9.65],
            ['id' => 'c0000001-0000-0000-0000-000000000071', 'name' => 'Étiquette Carton 780', 'type' => 'label', 'unit_price' => 6.50],
            ['id' => 'c0000001-0000-0000-0000-000000000072', 'name' => 'Étiquette Carton Coffret 5 Pcs', 'type' => 'label', 'unit_price' => 13.30],
            ['id' => 'c0000001-0000-0000-0000-000000000073', 'name' => 'Étiquette Carton Coffret 3 Pcs', 'type' => 'label', 'unit_price' => 13.50],
            ['id' => 'c0000001-0000-0000-0000-000000000074', 'name' => 'Étiquette Boîte Savon', 'type' => 'label', 'unit_price' => 6.50],
            ['id' => 'c0000001-0000-0000-0000-000000000075', 'name' => 'Étiquette Pochhette 3 Pcs', 'type' => 'label', 'unit_price' => 13.50],
        ];

        foreach ($items as $item) {
            $catSlug = $typeToCatSlug[$item['type']] ?? null;
            $pm = PackagingMaterial::create($item);
            if ($catSlug && isset($catBySlug[$catSlug])) {
                $pm->categories()->attach($catBySlug[$catSlug]);
            }
        }
    }
}
