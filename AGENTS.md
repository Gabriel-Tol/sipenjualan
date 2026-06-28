# AGENTS.md

## Project

CodeIgniter 4 web app — **Sistem Informasi Penjualan dan Stok Barang Toko Sembako Sinar Laris** (POS & inventory for a grocery store). Two roles: `admin` (full access) and `pemilik` (read-only + reports).

**Status:** Greenfield — only the CI4 starter skeleton exists. All features are specified in `prd.md`.

## Setup

```bash
composer install
cp env .env          # then set baseURL, database credentials
php spark migrate    # run after creating DB
```

- Web root is `public/`, not project root
- PHP 8.2+ required (intl, mbstring, mysqlnd extensions)
- MySQL 8 database — create it manually before migrating

## Commands

| Task | Command |
|---|---|
| Dev server | `php spark serve` |
| Run all tests | `composer test` or `vendor/bin/phpunit` |
| Run single test file | `vendor/bin/phpunit tests/unit/SomeTest.php` |
| Migrations | `php spark migrate` |
| Seed database | `php spark db:seed SeederName` |
| Create migration | `php spark make:migration MigrationName` |
| Create model | `php spark make:model ModelName` |
| Create controller | `php spark make:controller ControllerName` |
| Clear cache | `php spark cache:clear` |

## Architecture

- **MVC** — Controllers in `app/Controllers/`, Models in `app/Models/`, Views in `app/Views/`
- Views use CI4 `extend('layouts/main')` and `section('content')` for layouts
- Routes defined in `app/Config/Routes.php`
- Auth via **CodeIgniter Shield** — install with `composer require codeigniter4/shield`
- PDF generation via **DomPDF** — install with `composer require dompdf/dompdf`
- Assets (CSS/JS/images) go in `public/assets/`
- File uploads: `public/assets/uploads/barang/` (products), `public/assets/uploads/profil/` (users)

## Key Conventions

- SKU format: `BRG-YYYYMMDD-NNNN` (auto-generated)
- Transaction number format: `TRX-YYYYMMDD-NNNN`
- Receiving number format: `BMK-YYYYMMDD-NNNN`
- Template: **Lumino Bootstrap 5** — place in `public/assets/lumino/`
- Logs: `app/Models/LogAktivitasModel.php` records all CRUD actions
- Stock movements tracked in `mutasi_stok` table with before/after snapshots

## Source of Truth

`prd.md` is the complete spec — schema, user flows, page mapping, folder structure, milestones. Always refer to it before implementing features.

## Gotchas

- Do NOT point web server to project root — use `public/` only
- `env` must be copied to `.env` and configured before app works
- Test DB config uses SQLite in-memory (`phpunit.dist.xml`) — no MySQL needed for tests
- Code coverage reports go to `build/logs/`
- Migrations are excluded from autoloader — check `app/Database/Migrations/` manually
