<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['id' => 'a0000001-0000-0000-0000-000000000001', 'name' => 'Fournisseur Chimie', 'contact_name' => null, 'city' => 'Alger'],
            ['id' => 'a0000001-0000-0000-0000-000000000002', 'name' => 'Fournisseur Emballage', 'contact_name' => null, 'city' => 'Alger'],
            ['id' => 'a0000001-0000-0000-0000-000000000003', 'name' => 'Fournisseur Parfums', 'contact_name' => null, 'city' => 'Alger'],
            ['id' => 'a0000001-0000-0000-0000-000000000004', 'name' => 'Fournisseur Étiquettes', 'contact_name' => null, 'city' => 'Alger'],
            ['id' => 'a0000001-0000-0000-0000-000000000005', 'name' => 'Fournisseur Cartons', 'contact_name' => null, 'city' => 'Alger'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
