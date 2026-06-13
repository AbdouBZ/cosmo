<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin COSMO',
            'email' => 'admin@cosmo.dz',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->call([
            SystemSettingSeeder::class,
            CategorySeeder::class,
            UnitSeeder::class,
            SupplierSeeder::class,
            RawMaterialSeeder::class,
            PackagingMaterialSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
