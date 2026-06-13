<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Produits
            ['slug' => 'shampoing', 'name' => 'Shampoing'],
            ['slug' => 'eau_cologne', 'name' => 'Eau de Cologne'],
            ['slug' => 'lait', 'name' => 'Lait Nettoyant'],
            ['slug' => 'savon', 'name' => 'Savon'],
            ['slug' => 'talc', 'name' => 'Talc'],
            ['slug' => 'coffret', 'name' => 'Coffret'],
            ['slug' => 'huile', 'name' => 'Huile'],
            // Matières premières
            ['slug' => 'tensioactif', 'name' => 'Tensioactif'],
            ['slug' => 'conservateur', 'name' => 'Conservateur'],
            ['slug' => 'parfum', 'name' => 'Parfum'],
            ['slug' => 'solvant', 'name' => 'Solvant'],
            ['slug' => 'huile_vegetale', 'name' => 'Huile Végétale'],
            ['slug' => 'beurre', 'name' => 'Beurre'],
            ['slug' => 'actif', 'name' => 'Actif Cosmétique'],
            ['slug' => 'additif', 'name' => 'Additif'],
            ['slug' => 'poudre', 'name' => 'Poudre'],
            // Emballages
            ['slug' => 'flacon', 'name' => 'Flacon'],
            ['slug' => 'bouchon', 'name' => 'Bouchon / Cap'],
            ['slug' => 'etiquette', 'name' => 'Étiquette'],
            ['slug' => 'carton', 'name' => 'Carton / Boîte'],
            ['slug' => 'sac', 'name' => 'Sac / Sachet'],
            ['slug' => 'accessoire', 'name' => 'Accessoire'],
        ];

        foreach ($items as $item) {
            Category::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
