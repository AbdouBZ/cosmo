# COSMO — Seeders (Données Réelles)

> Généré le 13/06/2026 à partir des fichiers Excel source.

## Tables et volumes

| Table | Enregistrements |
|---|---|
| `system_settings` | 15 |
| `categories` | 23 |
| `units` | 6 |
| `suppliers` | 5 |
| `raw_materials` | 40 |
| `packaging_materials` | 45 |
| `products` | 16 |
| `product_formulas` | 95 |
| `product_packaging_configs` | 28 |

## Ordre d'exécution

```php
// DatabaseSeeder.php
$this->call([
    SystemSettingSeeder::class,  // 15 settings (dont 8 coûts de production)
    CategorySeeder::class,       // 23 catégories
    UnitSeeder::class,           // 6 unités (kg, L, g, mL, unité, carton)
    SupplierSeeder::class,       // 5 fournisseurs
    RawMaterialSeeder::class,    // 40 MP avec categories()->attach()
    PackagingMaterialSeeder::class, // 45 emballages avec categories()->attach()
    ProductSeeder::class,        // 16 produits avec formules + emballages + categories()->attach()
]);
```

## System Settings

```php
[
    ['key' => 'default_overhead_rate',      'value' => '0.0450', 'type' => 'decimal', 'desc' => 'Taux FG par défaut (4.5%)'],
    ['key' => 'default_tva_rate',           'value' => '0.19',   'type' => 'decimal', 'desc' => 'Taux TVA (19%)'],
    ['key' => 'invoice_prefix',             'value' => 'FAC',    'type' => 'string',  'desc' => 'Préfixe facture'],
    ['key' => 'company_name',               'value' => 'COSMO',  'type' => 'string',  'desc' => 'Nom société'],
    ['key' => 'daily_expense_rate',         'value' => '5497.56','type' => 'decimal', 'desc' => 'Frais journaliers DZD'],
    ['key' => 'monthly_fixed_costs',        'value' => '154316.67','type' => 'decimal','desc' => 'Charges fixes mensuelles DZD'],
    // Coûts de production par défaut (DZD/unité)
    ['key' => 'default_preparation_cost',   'value' => '2.78',   'type' => 'decimal', 'desc' => 'Coût préparation par défaut'],
    ['key' => 'default_filling_cost',       'value' => '1.85',   'type' => 'decimal', 'desc' => 'Coût remplissage par défaut'],
    ['key' => 'default_welding_cost',       'value' => '1.92',   'type' => 'decimal', 'desc' => 'Coût soudure par défaut'],
    ['key' => 'default_packing_cost',       'value' => '0.50',   'type' => 'decimal', 'desc' => 'Coût mise en colis par défaut'],
    ['key' => 'default_energy_cost',        'value' => '1.50',   'type' => 'decimal', 'desc' => 'Coût énergie par défaut'],
    ['key' => 'default_labor_cost',         'value' => '1.00',   'type' => 'decimal', 'desc' => 'Coût MO par défaut'],
    ['key' => 'default_transport_cost',     'value' => '2.08',   'type' => 'decimal', 'desc' => 'Coût transport par défaut'],
    ['key' => 'default_other_costs',        'value' => '1.00',   'type' => 'decimal', 'desc' => 'Autres coûts par défaut'],
]
```

## Catégories (23)

- **MP** : Base Lavante, Parfum, Conservateur, Épaississant, Solubilisant, Adoucissant, Ajusteur pH, Agent Moussant, Solvant, Hydratant, Active, Colorant, Exfoliant, Autre MP
- **Emballage** : Flacon, Bouchon, Pompe, Étiquette, Boîte, Sachet, Accessoire, Autre Emballage
- **Produit** : Shampoing, Eau de Cologne, Lait, Savon, Talc, Coffret, Huile

## Produits et formules

### Shampoing (185ml, 280ml, 780ml)
- 11 ingrédients : Texapon N 70 (10%), COD (1.5%), Déhithon B30 (2.5%), Eau ~82.4%

### Eau de Cologne (185ml, 280ml)
- Parfum 0.8-0.9%, Solubilisant 1.5%, Alcool 0.25%, Eau ~96.8-96.9%

### Lait Nettoyant (185ml, 280ml)
- 13 ingrédients : Net(o), Acide Stéarique, Gélifiant TEA, Eau ~91%

### Talc (Rond, Plat)
- Talc 99%, Parfum 0.05-0.1%

### Savon, Coffrets, Huiles
- Savon 100%, Huiles avec overhead 10%

## UUIDs

Format : `{prefix}0001-0000-0000-0000-0000000000{NN}`
- `a...` = suppliers
- `b...` = raw_materials
- `c...` = packaging_materials
- `d...` = products
