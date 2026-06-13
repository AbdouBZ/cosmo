# COSMO — Status de la Session

> Date : 13/06/2026

## ✅ Terminé

### Environnement
- PHP 8.5.7 (D:\php)
- Composer 2.10.1
- PostgreSQL 18 locale
- Base `cosmo` créée
- Node.js + npm

### Backend Laravel 13.15.0
- 23 migrations exécutées
- Packages : Sanctum, DomPDF
- UUID, SoftDeletes, casts decimal stricts

### Modèles (23)
1. `User` — Sanctum API tokens
2. `Supplier` — 5 fournisseurs
3. `RawMaterial` — 40 MP avec stock, alert threshold
4. `RawMaterialPriceHistory` — Historique prix
5. `PackagingMaterial` — 45 emballages (type au lieu de unit)
6. `Product` — 16 produits (8 coûts prod, stock_qty, overhead configurable)
7. `ProductFormula` — 95 formules
8. `ProductPackagingConfig` — 28 configs (role: primary_container, cap, label, box, carton, accessory, other)
9. `ProductCost` — Historique coûts (4 coûts d'étape ajoutés)
10. `SystemSetting` — 15 paramètres (8 coûts prod defaults)
11. `ProductionRun` — Ordres de production (planned/in_progress/completed/cancelled)
12. `ProductionRunRawMaterial` — Pivot MP planifiées
13. `StockMovement` — Mouvements de stock (movement_type étendu)
14. `Category` — 23 catégories polymorphes
15. `Unit` — 6 unités
16. `ProductPackagingConfig` — Accessor packaging_material_name

### Services
- `ProductCostCalculator` : 8 coûts (produit > system_settings > defaults)
- `ProductionPlanner` : planRun, completeRun, cancelRun, recordActualMaterialUsage
  - Déduction stock à la planification
  - Restauration stock à l'annulation
  - Incrément produit fini à la complétion
  - Ajustement si réel ≠ prévu

### API REST (16 endpoints)
| Méthode | Route | Description |
|---|---|---|
| GET/POST | /api/products | CRUD produits |
| GET/PUT/DELETE | /api/products/{id} | CRUD produit |
| GET/POST | /api/raw-materials | CRUD MP |
| GET/PUT/DELETE | /api/raw-materials/{id} | CRUD MP |
| GET | /api/raw-materials/{id}/price-history | Historique prix |
| GET/POST | /api/packaging-materials | CRUD emballages |
| GET/PUT/DELETE | /api/packaging-materials/{id} | CRUD emballages |
| GET/POST | /api/categories | CRUD catégories |
| PUT/DELETE | /api/categories/{id} | CRUD catégorie (bloqué si liée) |
| GET/POST | /api/units | CRUD unités |
| GET/POST | /api/production-runs | CRUD ordres production |
| POST | /api/production-runs/plan | Calcul besoins matières |
| POST | /api/production-runs/{id}/complete | Complétion + stock |
| POST | /api/products/{id}/calculate-cost | Calcul prix revient |
| GET | /api/products/{id}/costs/latest | Dernier calcul |
| GET/PUT | /api/settings | Paramètres système (8 coûts) |

### Frontend React (8 pages)
- **Dashboard** — Accueil
- **Produits** — CRUD complet : formules %, emballages (rôle/qté), 8 coûts prod, catégories pills, cartons par lot
- **Matières Premières** — CRUD + stock fields + unit select + prix + historique
- **Emballages** — CRUD + stock + type + prix
- **Catégories** — CRUD + search + 409 alert
- **Production** — Planifier (calcul MP + emballages + stock check), Démarrer, Terminer, Annuler, Détail
- **Paramètres** — Coûts par défaut modifiables

### UX / Cleanup
- Prix formatés (toLocaleString fr-DZ, 2 décimales)
- Rôles emballage traduits (primary_container → Flacon, cap → Bouchon, etc.)
- Colonnes montants alignées à droite
- Stock check rouge si insuffisant
- Quick-add catégorie + unité
- Sidebar navigation avec icônes

### Tests
- 29 tests, 57 assertions — couvre calcul coûts, planification, complétion

## 🔜 Prochaines étapes suggérées
1. Ajuster les valeurs seed des coûts pour coller à Excel (50.18 DA/unité Shampoing 185ml)
2. Vérifier que les calculs de coûts s'alignent avec le chiffrage Excel complet
3. Dashboard stock avec alertes colorées
4. Modules clients, commandes, factures
5. Export PDF (DomPDF)
