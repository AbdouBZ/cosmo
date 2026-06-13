<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'default_overhead_rate', 'value' => '0.0450', 'type' => 'decimal', 'description' => 'Taux de frais généraux par défaut (4.5%)'],
            ['key' => 'default_tva_rate', 'value' => '0.19', 'type' => 'decimal', 'description' => 'Taux TVA (19%)'],
            ['key' => 'invoice_prefix', 'value' => 'FAC', 'type' => 'string', 'description' => 'Préfixe numéro de facture'],
            ['key' => 'company_name', 'value' => 'COSMO', 'type' => 'string', 'description' => 'Nom de la société'],
            ['key' => 'daily_expense_rate', 'value' => '5497.56', 'type' => 'decimal', 'description' => 'Frais journaliers moyens DZD'],
            ['key' => 'monthly_fixed_costs', 'value' => '154316.67', 'type' => 'decimal', 'description' => 'Charges fixes mensuelles DZD'],
            ['key' => 'labor_cost', 'value' => '3.00', 'type' => 'decimal', 'description' => 'Coût main-d\'œuvre par unité (DZD)'],
            ['key' => 'energy_cost', 'value' => '1.92', 'type' => 'decimal', 'description' => 'Coût énergie par unité (DZD)'],
            ['key' => 'transport_cost', 'value' => '2.08', 'type' => 'decimal', 'description' => 'Coût transport par unité (DZD)'],
            ['key' => 'other_cost', 'value' => '1.00', 'type' => 'decimal', 'description' => 'Autres coûts par unité (DZD)'],
            ['key' => 'preparation_cost', 'value' => '2.78', 'type' => 'decimal', 'description' => 'Coût préparation par unité (DZD)'],
            ['key' => 'filling_cost', 'value' => '1.85', 'type' => 'decimal', 'description' => 'Coût remplissage par unité (DZD)'],
            ['key' => 'welding_cost', 'value' => '1.92', 'type' => 'decimal', 'description' => 'Coût soudure par unité (DZD)'],
            ['key' => 'packing_cost', 'value' => '0.50', 'type' => 'decimal', 'description' => 'Coût mise en colis par unité (DZD)'],
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
