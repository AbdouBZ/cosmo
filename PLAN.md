# COSMO — Plan d'Implémentation Complet

> **Plateforme de gestion de production et commerciale pour PME cosmétiques algériennes.**
> Stack : Laravel 11 (API) + React 18 + Vite + TypeScript + PostgreSQL + Tailwind CSS v3 + Shadcn/ui

---

## 0. Décisions Techniques Confirmées

| Décision | Choix |
|---|---|
| Base de données | **PostgreSQL** (local et VPS production) |
| Backend | Laravel 11 — API RESTful JSON |
| Frontend | React 18 + Vite + TypeScript (SPA) |
| UI | Shadcn/ui + Tailwind CSS v3 |
| Auth | Laravel Sanctum |
| PDF | Laravel DomPDF |
| Déploiement | VPS Linux + Caddy + Supervisor |
| Devise | DZD (Dinars Algériens) — Decimal strict, pas de float |
| Marge | 3 marges calculées : retail, wholesale, carton |
| Frais généraux | 4.5% par défaut, configurable par produit |
| Clés primaires | UUID partout |
| Langue interface | Français intégral |

---

## 1. Structure des Répertoires

```
D:\COSMO\
├── backend/                    # Projet Laravel API
│   ├── app/
│   │   ├── Models/
│   │   ├── Http/Controllers/Api/
│   │   ├── Services/
│   │   │   └── ProductCostCalculator.php
│   │   └── Observers/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   └── routes/api.php
├── frontend/                   # Projet React SPA
│   ├── src/
│   │   ├── components/ui/
│   │   ├── pages/
│   │   ├── hooks/
│   │   ├── lib/
│   │   └── types/
│   └── vite.config.ts
├── PLAN.md                     # Ce fichier
├── DATA_REFERENCE.md           # Données extraites des Excel
├── MIGRATIONS.md               # Toutes les migrations détaillées
├── API_SPEC.md                 # Spécification complète de l'API
├── BUSINESS_LOGIC.md           # Logique métier et formules
├── SEEDERS.md                  # Données réelles pour seeders
└── FRONTEND_SPEC.md            # Spécification des pages React
```

---

## 2. Phases de Développement

### Phase 1 — Référentiel & Prix de Revient (Semaines 1–3) 🔴 PRIORITÉ HAUTE

**Objectif :** Remplacer les fichiers Excel par un système web fiable.

#### Semaine 1 — Setup & Base de données ✅
- [x] `composer create-project laravel/laravel backend` (Laravel v13.15.0)
- [x] Configurer `.env` PostgreSQL (base `cosmo` créée)
- [x] Installer packages : `laravel/sanctum` v4.3, `barryvdh/laravel-dompdf` v3.1 (`ramsey/uuid` inclus)
- [x] Créer toutes les migrations (voir `MIGRATIONS.md`) — 13 migrations
- [x] `php artisan migrate` — toutes passées
- [x] Créer tous les Models Eloquent — UUID + relations + casts
- [x] Créer le seeder des données réelles (voir `SEEDERS.md`)

#### Semaine 2 — Service de calcul & API ✅
- [x] Implémenter `ProductCostCalculator` (service métier complet)
- [x] Créer `RawMaterialObserver` (déclenche recalcul sur changement de prix)
- [x] Créer `RawMaterialController` (CRUD + historique prix)
- [x] Créer `PackagingMaterialController` (CRUD + stock)
- [x] Créer `ProductController` (CRUD + formules + emballages)
- [x] Créer `CostController` (calcul manuel + historique)
- [x] Écrire les tests unitaires et d'intégration (29 tests, 57 assertions)
- [x] `php artisan test` — 100% ✅

#### Semaine 3 — Frontend Phase 1
- [ ] `npm create vite@latest frontend -- --template react-ts`
- [ ] Installer : `tailwindcss`, `shadcn/ui`, `axios`, `react-router-dom`, `recharts`, `react-hook-form`, `zod`
- [ ] Configurer Shadcn/ui
- [ ] Créer layout principal (sidebar nav, header)
- [ ] Page Dashboard (KPIs)
- [ ] Page Matières Premières (liste + formulaire + historique prix)
- [ ] Page Emballages (liste + formulaire + stock)
- [ ] Page Produits (liste + éditeur de formule + éditeur emballages + panneau coûts)

### Phase 2 — Production Planning (Semaines 4–5) 🔴 PRIORITÉ HAUTE
- [ ] Migration `production_runs`
- [ ] Service `ProductionPlanningService`
- [ ] Page création ordre de production avec vérification stock
- [ ] Rapport besoins en matières
- [ ] Workflow complétion production + déduction stock

### Phase 3 — Inventory Management (Semaines 6–7) 🟡 PRIORITÉ HAUTE
- [ ] Migration `stock_movements`
- [ ] Dashboard stock avec alertes colorées
- [ ] Saisie manuelle mouvements
- [ ] Historique mouvements
- [ ] Réconciliation inventaire physique

### Phase 4 — Commercial Trips (Semaines 8–9) 🟡 PRIORITÉ MOYENNE
- [ ] Migration `commercial_trips` + `trip_line_items`
- [ ] Simulation tournée (projection rentabilité)
- [ ] Enregistrement tournée réelle
- [ ] Historique + comparaison destinations
- [ ] Déduction stock automatique

### Phase 5 — Invoicing (Semaines 10–11) 🟡 PRIORITÉ MOYENNE
- [ ] Migration `invoices` + `invoice_items` + `clients`
- [ ] Création facture manuelle / depuis tournée
- [ ] Export PDF (DomPDF)
- [ ] Bon de livraison PDF
- [ ] Suivi paiements + alertes retard

### Phase 6 — Dashboard & Reports (Semaine 12) 🟢 PRIORITÉ NORMALE
- [ ] Dashboard KPI (CA, bénéfice net, alertes stock)
- [ ] Rapport évolution coûts produits
- [ ] Rapport performance ventes par destination
- [ ] Export Excel/CSV

---

## 3. Commandes de Démarrage Rapide

```bash
# Backend
cd D:\COSMO\backend
composer install
cp .env.example .env
php artisan key:generate
# Configurer DB_* dans .env (voir section 4)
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

## 5. Ordre de Création des Fichiers Backend (respecter cet ordre)

1. Migrations (dans l'ordre des FK)
2. Models avec relations
3. Observers
4. Services
5. Form Requests (validation)
6. API Controllers
7. Routes API
8. Seeders
9. Tests

---

## 6. Tests Obligatoires Phase 1

```bash
php artisan test --filter=ProductCostCalculatorTest
php artisan test --filter=FormulaValidationTest
php artisan test --filter=PriceHistoryTest
php artisan test --filter=AutoRecalcTest
```

Critères de validation manuelle :
- Shampoing 280ml → prix de revient ≈ 66.75 DZD ✓
- Eau de Cologne 280ml → prix de revient ≈ 50.31 DZD ✓
- Lait 280ml → prix de revient ≈ 55.76 DZD ✓
- Changer le prix du Texapon → recalcul automatique de tous les shampoings ✓
