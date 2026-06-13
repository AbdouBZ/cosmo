# COSMO — Plan d'Implémentation Complet

> **Plateforme de gestion de production et commerciale pour PME cosmétiques algériennes.**
> Stack : Laravel 13 (API) + React 19 + Vite 7 + TypeScript 5.9 + PostgreSQL 18 + Tailwind CSS v3 + Shadcn/ui

---

## 0. Décisions Techniques Confirmées

| Décision | Choix |
|---|---|
| Base de données | **PostgreSQL 18** |
| Backend | Laravel 13 — API RESTful JSON |
| Frontend | React 19 + Vite 7 + TypeScript 5.9 (SPA) |
| UI | Shadcn/ui (Radix primitives) + Tailwind CSS v3 |
| Auth | Laravel Sanctum |
| PDF | Laravel DomPDF |
| Devise | DZD (Dinars Algériens) — Decimal strict |
| Marge | 3 marges calculées : retail, wholesale, carton |
| Frais généraux | 4.5% par défaut, configurable par produit |
| Clés primaires | UUID partout |
| Langue interface | Français intégral |
| Format API | `{ data: ... }` |
| Catégories | Polymorphes many-to-many |

---

## 1. Structure des Répertoires

```
D:\COSMO\
├── backend/                    # Projet Laravel API
│   ├── app/
│   │   ├── Models/
│   │   ├── Http/Controllers/Api/
│   │   ├── Http/Requests/
│   │   ├── Services/
│   │   │   ├── ProductCostCalculator.php
│   │   │   └── ProductionPlanner.php
│   │   └── Observers/
│   ├── database/
│   │   ├── migrations/         # 23 migrations
│   │   └── seeders/
│   └── routes/api.php
├── frontend/                   # Projet React SPA
│   ├── src/
│   │   ├── components/ui/
│   │   ├── pages/
│   │   └── lib/
│   └── vite.config.ts
├── PLAN.md
├── MIGRATIONS.md
├── SEEDERS.md
└── STATUS.md
```

---

## 2. Phases de Développement

### Phase 1 — Référentiel & Prix de Revient ✅ TERMINÉE

- [x] Setup Laravel + PostgreSQL + Sanctum
- [x] 23 migrations (tables de base + catégories polymorphes + coûts production)
- [x] Tous les Modèles Eloquent avec relations
- [x] `ProductCostCalculator` (service métier, 8 coûts de production)
- [x] `RawMaterialObserver` (recalcul auto sur changement de prix)
- [x] CRUD API : Matières premières, Emballages, Produits, Catégories, Unités
- [x] Form Requests avec validation (category_ids, unit, batch config)
- [x] Catégories polymorphes many-to-many (pivot `categorizables`)
- [x] Suppression catégorie bloquée si éléments liés (409)
- [x] Seeders : 23 catégories, 40 MP, 45 emballages, 16 produits, 95 formules, 28 configs emballage
- [x] Frontend complet : Produits (formules % + emballages + coûts production + catégories)
- [x] Batch exprimé en cartons dans l'UI (calcul auto → kg)
- [x] Tests unitaires et d'intégration

### Phase 2 — Production Planning ✅ TERMINÉE

- [x] `ProductionPlanner` : `planRun`, `completeRun`, `cancelRun`, `recordActualMaterialUsage`
- [x] Workflow : Planifier → Démarrer → Terminer → Annuler
- [x] Calcul besoins MP + Emballages + unités estimées
- [x] Vérification stock disponible (alerte rouge si manque)
- [x] **Déduction stock** MP + Emballages à la planification
- [x] **Restauration stock** à l'annulation (seulement si statut 'planned')
- [x] **Incrément stock** produit fini à la complétion
- [x] Ajustement stock si réel ≠ prévu
- [x] `StockMovement` : production_reservation, production_cancellation, production_adjustment
- [x] Interface complète : création, détails, complétion, annulation
- [x] Détail ordre : MP planifiées + emballages + cartons estimés
- [x] Prix formatés (séparateur milliers, 2 décimales)
- [x] Rôles emballage traduits en français

### Phase 3 — Inventory Management 🟡 À VENIR
- [ ] Dashboard stock avec alertes colorées
- [ ] Saisie manuelle mouvements
- [ ] Historique mouvements complet
- [ ] Réconciliation inventaire physique

### Phase 4 — Commercial Trips 🟡 PRIORITÉ MOYENNE
- [ ] Migrations `commercial_trips` + `trip_line_items`
- [ ] Simulation tournée (projection rentabilité)
- [ ] Enregistrement tournée réelle
- [ ] Déduction stock automatique

### Phase 5 — Invoicing 🟡 PRIORITÉ MOYENNE
- [ ] Migrations `invoices` + `invoice_items` + `clients`
- [ ] Création facture manuelle / depuis tournée
- [ ] Export PDF (DomPDF)
- [ ] Suivi paiements + alertes retard

### Phase 6 — Dashboard & Reports 🟢 PRIORITÉ NORMALE
- [ ] Dashboard KPI (CA, bénéfice net, alertes stock)
- [ ] Rapport évolution coûts produits
- [ ] Export Excel/CSV

---

## 3. Commandes de Démarrage Rapide

```bash
# Backend
cd D:\COSMO\backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve --port=8000

# Frontend
cd D:\COSMO\frontend
npm install
npm run dev   # http://localhost:5173
```

---

## 4. Configuration .env Backend

```env
APP_NAME=COSMO
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=cosmo
DB_USERNAME=postgres
DB_PASSWORD=your_password

SANCTUM_STATEFUL_DOMAINS=localhost:5173
SESSION_DOMAIN=localhost
CORS_ALLOWED_ORIGINS=http://localhost:5173
```

---

## 5. Stack Technique Finale

| Composant | Version |
|---|---|
| Laravel | 13.15.0 |
| PHP | 8.5.7 |
| PostgreSQL | 18 |
| React | 19 |
| Vite | 7.3.5 |
| TypeScript | 5.9 |
| Tailwind CSS | 3 |
| Shadcn/ui | latest |
| DomPDF | 3.1 |
| Sanctum | 4.3 |
