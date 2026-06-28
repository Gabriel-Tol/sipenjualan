# AGENTS.md

## Project

CodeIgniter 4 web app — **Sistem Informasi Penjualan dan Stok Barang Toko Sembako Sinar Laris** (POS & inventory for a grocery store). Two roles: `admin` (full CRUD access) and `pemilik` (read-only + reports).

**Status:** Core features implemented — auth, CRUD barang/kategori/supplier, POS, barang masuk, stok mutations, PDF nota. Missing: Laporan/PDF reports, dashboard charts, Log Aktivitas, Pengguna management, and test coverage.

## Setup

```bash
composer install
cp env .env          # set app.baseURL, database credentials (MySQL, db: sipenjualan)
php spark migrate    # run all migrations (8 tables + assign-admin-group seeder)
```

- Web root is `public/`, not project root
- PHP 8.2+ required (intl, mbstring, mysqlnd extensions)
- MySQL 8 database — create manually before migrating
- `.env` already configured with `localhost:8080` and `sipenjualan` DB

## Commands

| Task | Command |
|---|---|
| Dev server | `php spark serve` |
| Run all tests | `composer test` or `vendor/bin/phpunit` |
| Run single test file | `vendor/bin/phpunit tests/unit/SomeTest.php` |
| Migrations | `php spark migrate` |
| Create migration | `php spark make:migration MigrationName` |
| Create model | `php spark make:model ModelName` |
| Create controller | `php spark make:controller ControllerName` |

## Architecture

- **MVC** — Controllers in `app/Controllers/`, Models in `app/Models/`, Views in `app/Views/`
- Layout: `app/Views/layouts/main.php` — custom **Tailwind CSS** design (NOT Bootstrap/Lumino)
- Routes in `app/Config/Routes.php` — all admin routes behind `['filter' => 'group:admin']`
- Auth via **CodeIgniter Shield** — username-based login, custom `LoginController` override at `app/Controllers/Auth/LoginController.php`
- PDF via **DomPDF** — used in `TransaksiController::notaPdf()` for A5 receipt, paper set to `A5 portrait`
- Frontend: Tailwind CDN + Phosphor Icons + Playfair Display font. No build step.
- Assets in `public/assets/` (uploads: `public/assets/uploads/barang/`)

## Key Conventions

- SKU format: `BRG-YYYYMMDD-NNNN` (auto-generated in `BarangModel::generateKodeSKU()`)
- Transaction number: `TRX-YYYYMMDD-NNNN` (auto-generated in `TransaksiModel::generateNoTransaksi()`)
- Receiving number: `BMK-YYYYMMDD-NNNN` (auto-generated in `BarangMasukModel`)
- Stock mutations tracked via `MutasiStokModel::recordMutasi()` — records before/after snapshots
- POS (`TransaksiController::store()`) accepts JSON POST, returns JSON with `redirect` URL
- Barcode/QR not implemented

## Source of Truth

`prd.md` is the full spec (schema, flows, page mapping, milestones). `flow.md` has UI wireframes and flow diagrams. Always refer to them before implementing features.

## Gotchas

- Do NOT point web server to project root — use `public/` only
- `.env` must exist and have correct DB credentials before app works
- Test config in `phpunit.dist.xml` uses CI4 bootstrap (no MySQL configured for tests yet)
- `composer.json` excludes `**/Database/Migrations/**` from autoloader — models don't auto-discover migrations
- Shield login uses **username** only (not email) — see `Config/Auth.php::$validFields = ['username']`
- Shield registration is disabled (`$allowRegistration = false`)
- `TransaksiController::store()` uses DB transactions with `transException(true)` — always wrap multi-table writes this way
- Flash messages use `session()->getFlashdata('success')` and `getFlashdata('error')` — views check both
