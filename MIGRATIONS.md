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
9. production_runs
10. stock_movements
11. clients
12. commercial_trips
13. trip_line_items
14. invoices
15. invoice_items
16. system_settings
17. users (Laravel default + roles)

---

## 1. create_suppliers_table

```php
Schema::create('suppliers', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('name');
    $table->string('contact_name')->nullable();
    $table->string('phone')->nullable();
    $table->string('email')->nullable();
    $table->string('address')->nullable();
    $table->string('city')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->softDeletes();
});
```

## 2. create_raw_materials_table

```php
Schema::create('raw_materials', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('name');
    $table->enum('unit', ['kg', 'L', 'g'])->default('kg');
    $table->decimal('price_per_kg', 12, 4);         // Prix courant DZD/kg
    $table->foreignUuid('supplier_id')->nullable()->constrained()->nullOnDelete();
    $table->decimal('stock_qty', 12, 3)->default(0); // En kg
    $table->decimal('stock_alert_threshold', 12, 3)->default(0);
    $table->text('notes')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->softDeletes();
});
```

## 3. create_raw_material_price_histories_table

```php
Schema::create('raw_material_price_histories', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->foreignUuid('raw_material_id')->constrained()->cascadeOnDelete();
    $table->decimal('old_price', 12, 4);
    $table->decimal('new_price', 12, 4);
    $table->timestamp('price_change_date');
    $table->string('source')->nullable(); // 'manual', 'import', etc.
    $table->text('notes')->nullable();
    $table->timestamps();
});
```

## 4. create_packaging_materials_table

```php
Schema::create('packaging_materials', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('name');
    $table->enum('type', ['bottle', 'cap', 'box', 'label', 'bag', 'carton_box', 'accessory', 'other']);
    $table->integer('volume_ml')->nullable();         // Pour bouteilles
    $table->decimal('unit_price', 12, 4);            // Prix standard DZD/unité
    $table->decimal('unit_price_ikhlas', 12, 4)->nullable(); // Prix Ikhlas (2ème tarif)
    $table->integer('carton_qty')->default(1);       // Unités par carton
    $table->decimal('carton_price', 12, 4)->nullable();
    $table->decimal('carton_price_ikhlas', 12, 4)->nullable();
    $table->string('dimensions')->nullable();         // Ex: "32X24,5X18"
    $table->integer('stock_qty')->default(0);
    $table->integer('stock_alert_threshold')->default(0);
    $table->text('notes')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->softDeletes();
});
```

## 5. create_products_table

```php
Schema::create('products', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('name');
    $table->enum('category', [
        'shampoing', 'eau_cologne', 'lait', 'savon',
        'talc', 'coffret', 'huile', 'autre'
    ]);
    $table->integer('volume_ml')->nullable();         // 185, 280, 780, 1000 — null pour savon/talc/coffret
    $table->integer('units_per_carton');             // Pièces par carton de vente
    $table->decimal('selling_price_retail', 12, 4)->nullable();    // Prix détail/unité
    $table->decimal('selling_price_wholesale', 12, 4)->nullable(); // Prix gros/unité
    $table->decimal('selling_price_carton', 12, 4)->nullable();    // Prix carton
    $table->decimal('overhead_rate', 5, 4)->default(0.0450);      // 4.5% par défaut
    $table->integer('stock_qty')->default(0);        // Stock produits finis (unités)
    $table->integer('stock_alert_threshold')->default(0);
    $table->boolean('is_active')->default(true);
    $table->text('notes')->nullable();
    $table->timestamps();
    $table->softDeletes();
});
```

## 6. create_product_formulas_table

```php
Schema::create('product_formulas', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->foreignUuid('product_id')->constrained()->cascadeOnDelete();
    $table->foreignUuid('raw_material_id')->constrained()->restrictOnDelete();
    $table->decimal('percentage', 7, 4);             // Ex: 10.5000 pour 10.5%
    $table->decimal('cost_per_unit', 12, 6)->nullable(); // Calculé : contribution au coût/unité
    $table->timestamps();

    // Contrainte : un ingrédient unique par produit
    $table->unique(['product_id', 'raw_material_id']);
});
```

## 7. create_product_packaging_configs_table

```php
Schema::create('product_packaging_configs', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->foreignUuid('product_id')->constrained()->cascadeOnDelete();
    $table->foreignUuid('packaging_material_id')->constrained('packaging_materials')->restrictOnDelete();
    $table->enum('role', [
        'primary_container', 'cap', 'label', 'box',
        'carton', 'accessory', 'other'
    ]);
    $table->decimal('quantity', 8, 4)->default(1.0000); // Qté par unité de produit fini
    $table->decimal('cost_per_unit', 12, 6)->nullable(); // Calculé
    $table->timestamps();
});
```

## 8. create_product_costs_table

```php
Schema::create('product_costs', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->foreignUuid('product_id')->constrained()->cascadeOnDelete();
    $table->timestamp('computed_at');
    // Composantes du coût (toutes DZD/unité)
    $table->decimal('raw_material_cost', 12, 4);     // Coût matière + overhead
    $table->decimal('overhead_rate', 5, 4);          // Taux FG appliqué
    $table->decimal('overhead_amount', 12, 4);       // Montant FG
    $table->decimal('packaging_cost', 12, 4);        // Coût emballage/unité
    $table->decimal('labor_cost', 12, 4)->default(0);
    $table->decimal('energy_cost', 12, 4)->default(0);
    $table->decimal('transport_cost', 12, 4)->default(0);
    $table->decimal('other_costs', 12, 4)->default(0);
    $table->decimal('total_cost', 12, 4);            // Prix de revient total
    // Marges par canal
    $table->decimal('margin_retail_pct', 7, 4)->nullable();
    $table->decimal('margin_wholesale_pct', 7, 4)->nullable();
    $table->decimal('margin_carton_pct', 7, 4)->nullable();
    // Snapshot des prix de vente au moment du calcul
    $table->decimal('selling_price_retail_snapshot', 12, 4)->nullable();
    $table->decimal('selling_price_wholesale_snapshot', 12, 4)->nullable();
    $table->decimal('selling_price_carton_snapshot', 12, 4)->nullable();
    $table->string('trigger')->default('manual'); // 'manual', 'price_change', 'import'
    $table->timestamps();
});
```

## 9. create_production_runs_table

```php
Schema::create('production_runs', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->foreignUuid('product_id')->constrained()->restrictOnDelete();
    $table->decimal('batch_kg', 10, 3)->default(100); // Taille du lot en kg
    $table->integer('units_produced')->nullable();
    $table->integer('cartons_produced')->nullable();
    $table->date('production_date');
    $table->enum('status', ['planned', 'in_progress', 'completed', 'cancelled'])->default('planned');
    $table->decimal('actual_yield_pct', 5, 2)->nullable(); // Rendement réel vs théorique
    $table->text('notes')->nullable();
    $table->timestamps();
    $table->softDeletes();
});
```

## 10. create_stock_movements_table

```php
Schema::create('stock_movements', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->enum('entity_type', ['raw_material', 'packaging', 'finished_product']);
    $table->uuid('entity_id');                       // FK polymorphique
    $table->enum('movement_type', [
        'purchase', 'production_use', 'production_output',
        'sale', 'adjustment', 'waste', 'return'
    ]);
    $table->decimal('quantity', 12, 4);              // + entrant, - sortant
    $table->decimal('unit_cost', 12, 4)->nullable(); // Coût unitaire au moment du mouvement
    $table->uuid('reference_id')->nullable();        // production_run_id, trip_id, invoice_id
    $table->string('reference_type')->nullable();
    $table->timestamp('moved_at');
    $table->text('notes')->nullable();
    $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamps();

    $table->index(['entity_type', 'entity_id']);
    $table->index('moved_at');
});
```

## 11. create_clients_table

```php
Schema::create('clients', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('name');
    $table->string('contact_name')->nullable();
    $table->string('phone')->nullable();
    $table->string('email')->nullable();
    $table->string('address')->nullable();
    $table->string('city')->nullable();
    $table->string('nif')->nullable();              // Numéro fiscal
    $table->string('nis')->nullable();
    $table->string('rc')->nullable();               // Registre de commerce
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->softDeletes();
});
```

## 12. create_commercial_trips_table

```php
Schema::create('commercial_trips', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('destination');                  // 'Oran', 'Alger', 'Est', 'Sud', etc.
    $table->date('departure_date');
    $table->date('return_date')->nullable();
    $table->integer('days_count')->default(1);
    $table->decimal('daily_expense_rate', 12, 4)->default(5497.56); // Frais/jour DZD
    $table->enum('status', ['simulation', 'planned', 'in_progress', 'completed', 'cancelled'])->default('simulation');
    // Totaux calculés
    $table->decimal('total_revenue', 12, 4)->nullable();
    $table->decimal('total_cost_of_goods', 12, 4)->nullable();
    $table->decimal('gross_profit', 12, 4)->nullable();
    $table->decimal('total_expenses', 12, 4)->nullable();
    $table->decimal('net_profit', 12, 4)->nullable();
    $table->decimal('net_margin_pct', 7, 4)->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();
    $table->softDeletes();
});
```

## 13. create_trip_line_items_table

```php
Schema::create('trip_line_items', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->foreignUuid('commercial_trip_id')->constrained()->cascadeOnDelete();
    $table->foreignUuid('product_id')->constrained()->restrictOnDelete();
    $table->integer('cartons_sold');
    $table->integer('units_per_carton');             // Snapshot
    $table->decimal('unit_price_sold', 12, 4);
    $table->decimal('unit_cost_snapshot', 12, 4);   // Prix de revient au moment de la vente
    $table->decimal('total_revenue', 12, 4);         // Calculé
    $table->decimal('total_cost', 12, 4);            // Calculé
    $table->decimal('margin_pct', 7, 4)->nullable(); // Calculé
    $table->timestamps();
});
```

## 14. create_invoices_table

```php
Schema::create('invoices', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('invoice_number')->unique();      // FAC-2026-0001
    $table->foreignUuid('client_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignUuid('commercial_trip_id')->nullable()->constrained()->nullOnDelete();
    $table->date('issue_date');
    $table->date('due_date')->nullable();
    $table->enum('status', ['draft', 'sent', 'paid', 'overdue', 'cancelled'])->default('draft');
    $table->decimal('subtotal_ht', 12, 4)->default(0);
    $table->decimal('tva_rate', 5, 4)->default(0.19);
    $table->decimal('tva_amount', 12, 4)->default(0);
    $table->decimal('total_ttc', 12, 4)->default(0);
    $table->decimal('amount_paid', 12, 4)->default(0);
    $table->date('payment_date')->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();
    $table->softDeletes();
});
```

## 15. create_invoice_items_table

```php
Schema::create('invoice_items', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->foreignUuid('invoice_id')->constrained()->cascadeOnDelete();
    $table->foreignUuid('product_id')->nullable()->constrained()->nullOnDelete();
    $table->string('description');
    $table->integer('quantity');
    $table->decimal('unit_price', 12, 4);
    $table->decimal('total_ht', 12, 4);
    $table->timestamps();
});
```

## 16. create_system_settings_table

```php
Schema::create('system_settings', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->string('key')->unique();
    $table->text('value')->nullable();
    $table->string('type')->default('string'); // 'string', 'decimal', 'boolean', 'json'
    $table->string('description')->nullable();
    $table->timestamps();
});
```

**Valeurs initiales (seeder) :**
```php
[
    ['key' => 'default_overhead_rate',     'value' => '0.0450', 'type' => 'decimal', 'description' => 'Taux de frais généraux par défaut (4.5%)'],
    ['key' => 'default_tva_rate',          'value' => '0.19',   'type' => 'decimal', 'description' => 'Taux TVA (19%)'],
    ['key' => 'invoice_prefix',            'value' => 'FAC',    'type' => 'string',  'description' => 'Préfixe numéro de facture'],
    ['key' => 'company_name',              'value' => 'COSMO',  'type' => 'string',  'description' => 'Nom de la société'],
    ['key' => 'daily_expense_rate',        'value' => '5497.56','type' => 'decimal', 'description' => 'Frais journaliers moyens DZD'],
    ['key' => 'monthly_fixed_costs',       'value' => '154316.67','type' => 'decimal','description' => 'Charges fixes mensuelles DZD'],
]
```

---

## Notes Importantes

- Toutes les valeurs financières sont en **decimal strict** — jamais de float PHP natif dans les calculs
- Utiliser `bcmath` pour les calculs PHP ou les fonctions Decimal de PostgreSQL
- Les champs `*_snapshot` capturent les valeurs au moment de l'événement (vente, production)
- Les `softDeletes` permettent l'archivage sans perte de données historiques
