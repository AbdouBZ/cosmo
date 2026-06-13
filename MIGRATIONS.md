# COSMO — Migrations PostgreSQL Complètes

> Toutes les tables utilisent des UUID comme clés primaires.
> Créer dans cet ordre pour respecter les contraintes FK.

---

## Ordre de Création

1. suppliers
2. raw_materials
3. raw_material_price_histories
4. packaging_materials
5. products
6. product_formulas
7. product_packaging_configs
8. product_costs
9. system_settings
10. production_runs
11. stock_movements
12. production_run_raw_materials
13. categories, units, containers
14. add_category_id_to_materials
15. create_categorizables (pivot polymorphe)
16. add_production_step_costs_to_product_costs
17. make_product_category_nullable
18. add_production_costs_to_products
19. update_stock_movements_movement_type

---

## Migrations détaillées

### 1–10. Migrations initiales

Voir historique ci-dessous pour les schémas complets.

### 11. create_categories_units_and_containers (2026_06_13_120000)

```php
Schema::create('categories', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('name')->unique();
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->softDeletes();
});

Schema::create('units', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('name');
    $table->string('symbol');
    $table->enum('type', ['weight', 'volume', 'quantity'])->default('weight');
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
```

### 12. add_category_id_to_materials (2026_06_13_153355)

Ajoute `category_id` nullable sur `raw_materials`, `packaging_materials`, `products`.
Cette colonne est ensuite dépréciée par la migration suivante.

### 13. create_categorizables_table (2026_06_13_160000)

```php
Schema::create('categorizables', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->foreignUuid('category_id')->constrained()->cascadeOnDelete();
    $table->uuidMorphs('categorizable');
    $table->timestamps();
    $table->unique(['category_id', 'categorizable_id', 'categorizable_type'], 'categorizable_unique');
});
```

Migre les données de `{table}.category_id` vers la table pivot, puis supprime les colonnes `category_id`.

### 14. add_production_step_costs_to_product_costs (2026_06_13_161223)

```php
$table->decimal('preparation_cost', 12, 4)->default(0);
$table->decimal('filling_cost', 12, 4)->default(0);
$table->decimal('welding_cost', 12, 4)->default(0);
$table->decimal('packing_cost', 12, 4)->default(0);
```

### 15. make_product_category_nullable (2026_06_13_170000)

Rend la colonne `products.category` nullable (pour les catégories polymorphes).

### 16. add_production_costs_to_products (2026_06_13_171000)

```php
$table->decimal('preparation_cost', 12, 4)->nullable();
$table->decimal('filling_cost', 12, 4)->nullable();
$table->decimal('welding_cost', 12, 4)->nullable();
$table->decimal('packing_cost', 12, 4)->nullable();
$table->decimal('energy_cost', 12, 4)->nullable();
$table->decimal('labor_cost', 12, 4)->nullable();
$table->decimal('transport_cost', 12, 4)->nullable();
$table->decimal('other_costs', 12, 4)->nullable();
```

### 17. update_stock_movements_movement_type (2026_06_13_210000)

```sql
ALTER TABLE stock_movements DROP CONSTRAINT IF EXISTS stock_movements_movement_type_check;
ALTER TABLE stock_movements ADD CONSTRAINT stock_movements_movement_type_check
  CHECK (movement_type::text = ANY (ARRAY[
    'purchase', 'production_use', 'production_output',
    'sale', 'adjustment', 'waste', 'return',
    'production_reservation', 'production_cancellation'
  ]));
```

---

## Notes Importantes

- Toutes les valeurs financières sont en **decimal strict**
- Les `softDeletes` permettent l'archivage sans perte de données historiques
- Les catégories sont polymorphes (un item peut avoir plusieurs catégories)
- Les nouveaux types de mouvement `production_reservation` et `production_cancellation` gèrent la réservation/annulation de stock
