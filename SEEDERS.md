# COSMO — Seeders (Données Réelles)

> Généré le 13/06/2026 à partir des fichiers Excel source.

## Tables et volumes

| Table | Enregistrements |
|---|---|
| `system_settings` | 6 |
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
    SystemSettingSeeder::class,
    SupplierSeeder::class,
    RawMaterialSeeder::class,
    PackagingMaterialSeeder::class,
    ProductSeeder::class,
]);
```

## Produits et formules

### Shampoing (185ml, 280ml, 780ml)
Formule à 11 ingrédients avec base :
- Texapon N 70 (10%) + COD (1.5%) + Déhithon B30 (2.5%)
- Eau ~82.4%

### Eau de Cologne (185ml, 280ml)
- Parfum 0.8-0.9%, Solubilisant 1.5%, Alcool 0.25%
- Eau ~96.8-96.9%

### Lait Nettoyant (185ml, 280ml)
- 13 ingrédients : Net(o), Acide Stéarique, Gélifiant TEA, etc.
- Eau ~91%

### Talc (Rond, Plat)
- Talc 99%, Parfum 0.05-0.1%

### Savon
- Savon 100%

### Coffrets
- Pochette 3 Pcs, Coffret 3/5 Pcs, Binoir 5 Pcs

### Huiles
- Huile Chauffante 1L (7 ingrédients, overhead 10%)
- Huile Cheveux 1L (5 ingrédients, overhead 10%)

## UUIDs utilisés

Format : `{prefix}0001-0000-0000-0000-0000000000{NN}`
- `a...` = suppliers
- `b...` = raw_materials
- `c...` = packaging_materials
- `d...` = products
