# Design Spec — Phase 1-2: Setup + Auth + Master Data

> **Date:** 2026-06-27
> **Scope:** Phase 1 (Project Setup) + Phase 2 (Auth & Master Data)
> **Project:** Sistem Informasi Penjualan dan Stok Barang Toko Sembako Sinar Laris

---

## 1. Decisions

| Decision | Choice |
|---|---|
| Scope | Phase 1-2 only (Setup + Auth + Master Data) |
| UI Framework | Plain Bootstrap 5 via CDN (no Lumino) |
| Database | MySQL 8 via Laragon, DB name: `sipenjualan` |
| Admin seed | Auto-insert via migration |
| Sidebar | Fixed sidebar layout (250px width) |
| Product photos | Single photo, auto-resize to 500x500px |
| Auth approach | CodeIgniter Shield (Shield-First) |

---

## 2. Architecture Overview

### What gets built:

| Layer | Files | Purpose |
|---|---|---|
| **Migrations** | `CreateUsersTable`, `CreateKategoriBarangTable`, `CreateBarangTable` | Schema + admin seed |
| **Seeders** | `KategoriSeeder`, `BarangSeeder` | Default categories + sample products |
| **Models** | `BarangModel`, `KategoriBarangModel` | Business logic + SKU generation |
| **Controllers** | `DashboardController`, `KategoriController`, `BarangController` | Request handling (auth handled by Shield) |
| **Views** | `layouts/main.php`, `layouts/auth.php`, `dashboard/index.php`, `kategori/*`, `barang/*` | UI |
| **Config** | `AuthGroups.php`, `Routes.php`, `Filters.php` | Auth + routing |

### Shield Integration:

```bash
composer require codeigniter4/shield
php spark shield:install
php spark shield:publish views
```

Shield provides: login, register, password reset, session management, CSRF protection.

We customize: Shield's views (Bootstrap 5 styling), Shield's groups (admin + pemilik roles).

---

## 3. Route Structure

Auth routes (`/login`, `/register`, `/logout`, etc.) are handled automatically by Shield.

Custom routes (protected by `auth` filter):

```php
// Dashboard
$routes->get('/', 'DashboardController::index');

// Kategori — CI4 resource routing (index, create, show, edit, delete)
$routes->resource('kategori', ['filter' => 'permission:admin-access']);

// Barang — CI4 resource routing + custom search endpoint
$routes->resource('barang', ['filter' => 'permission:admin-access']);
$routes->get('barang/search', 'BarangController::search');  // AJAX JSON
```

CI4 `resource()` auto-maps:
| URI | Method | Controller Method |
|---|---|---|
| `/kategori` | GET | `index` |
| `/kategori/create` | GET | `create` |
| `/kategori` | POST | `store` |
| `/kategori/{id}` | GET | `show` |
| `/kategori/{id}/edit` | GET | `edit` |
| `/kategori/{id}` | PUT/PATCH | `update` |
| `/kategori/{id}` | DELETE | `delete` |

---

## 4. Database Migrations

### Migration 1: Extend `users` table with custom columns

Shield's `php spark shield:install` creates the base `users` table. We create an additional migration to add our custom columns:

```sql
ALTER TABLE users
ADD COLUMN nama_lengkap VARCHAR(100) NOT NULL AFTER password,
ADD COLUMN role ENUM('admin', 'pemilik') DEFAULT 'admin' AFTER nama_lengkap,
ADD COLUMN is_active TINYINT(1) DEFAULT 1 AFTER role;
```

After running this migration, we insert one default admin user:
- Username: `admin`
- Email: `admin@sinarlaris.com`
- Password: `admin123` (hashed via `password_hash()`)
- Role: `admin`

### Migration 2: `kategori_barang` table

| Column | Type | Notes |
|---|---|---|
| id | INT PK AI | |
| nama_kategori | VARCHAR(100) | Unique |
| deskripsi | TEXT NULL | Optional |
| created_at | DATETIME | |

### Migration 3: `barang` table

| Column | Type | Notes |
|---|---|---|
| id | INT PK AI | |
| kode_sku | VARCHAR(30) | Unique, format `BRG-YYYYMMDD-NNNN` |
| nama_barang | VARCHAR(150) | |
| kategori_id | INT FK → kategori_barang | ON DELETE RESTRICT |
| harga_beli | DECIMAL(12,2) | |
| harga_jual | DECIMAL(12,2) | |
| stok | INT DEFAULT 0 | |
| stok_minimum | INT DEFAULT 0 | |
| satuan | VARCHAR(20) | kg, liter, pcs, karton |
| foto_barang | VARCHAR(255) NULL | Path in `public/assets/uploads/barang/` |
| is_active | TINYINT(1) DEFAULT 1 | |
| created_at | DATETIME | |
| updated_at | DATETIME | |

---

## 5. Shield Configuration

### Groups & Permissions

| Group | Permissions | Description |
|---|---|---|
| `admin` | `admin-access`, `barang-view`, `barang-create`, `barang-edit`, `barang-delete`, `kategori-view`, `kategori-create`, `kategori-edit`, `kategori-delete`, `pengguna-view`, `pengguna-create`, `pengguna-edit` | Full access |
| `pemilik` | `admin-access`, `barang-view`, `kategori-view`, `laporan-view` | Read-only + reports |

### Config: `app/Config/AuthGroups.php`

```php
public array $groups = [
    ['name' => 'admin',  'description' => 'Administrator'],
    ['name' => 'pemilik', 'description' => 'Pemilik Toko'],
];

public array $permissions = [
    'admin-access'    => 'Access admin dashboard',
    'barang-view'     => 'View barang',
    'barang-create'   => 'Create barang',
    'barang-edit'     => 'Edit barang',
    'barang-delete'   => 'Delete barang',
    'kategori-view'   => 'View kategori',
    'kategori-create' => 'Create kategori',
    'kategori-edit'   => 'Edit kategori',
    'kategori-delete' => 'Delete kategori',
    'pengguna-view'   => 'View users',
    'pengguna-create' => 'Create users',
    'pengguna-edit'   => 'Edit users',
    'laporan-view'    => 'View reports',
];
```

### Route Protection:

```php
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->resource('kategori', ['filter' => 'permission:admin-access']);
    $routes->resource('barang', ['filter' => 'permission:admin-access']);
});
```

---

## 6. Layout Structure

### Layout 1: `app/Views/layouts/main.php`

Fixed sidebar (250px) + top navbar + content area.

**Sidebar structure:**
- Logo + app name at top
- Navigation links (highlight active page)
- User info + logout at bottom
- Fixed position, 250px width
- Content area has `margin-left: 250px`

### Layout 2: `app/Views/layouts/auth.php`

Simple centered layout for login/register — no sidebar, just a Bootstrap card centered on screen.

### View Inheritance:

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
    <!-- page content -->
<?= $this->endSection() ?>
```

### Sidebar Menu Items (Phase 1-2):

| Menu | Icon | Route | Permission |
|---|---|---|---|
| Dashboard | speedometer2 | `/` | admin-access |
| Barang | box-seam | `/barang` | barang-view |
| Kategori | tags | `/kategori` | kategori-view |

---

## 7. Models

### `BarangModel`

- Table: `barang`
- `generateKodeSKU()` — format `BRG-YYYYMMDD-NNNN`, daily counter
- `getStokKritis()` — where `stok <= stok_minimum`
- `search($keyword)` — search by `nama_barang` or `kode_sku`
- SKU generation in `beforeInsert()` event

### `KategoriBarangModel`

- Table: `kategori_barang`
- Standard CRUD, no custom methods

---

## 8. Controllers

### `DashboardController`

```php
public function index() {
    // Queries:
    // - Total barang count
    // - Kritikal stok count (stok <= stok_minimum)
    // - Kategori count
    // Returns dashboard view with stat cards
}
```

### `BarangController`

```php
public function index()      // List with DataTable
public function create()     // Add form with category dropdown
public function store()      // Save + handle photo upload + resize
public function show($id)    // Detail view
public function edit($id)    // Pre-filled edit form
public function update($id)  // Update + optional photo replacement
public function delete($id)  // Check dependencies, then delete
public function search()     // AJAX GET -> JSON
```

### `KategoriController`

```php
public function index()      // List categories
public function create()     // Add form
public function store()      // Save
public function edit($id)    // Edit form
public function update($id)  // Update
public function delete($id)  // Delete (check barang dependency first)
```

---

## 9. File Upload Handling

In `BarangController::store()`:

1. Get uploaded file
2. Validate: image types only (jpg, png, webp), max 2MB
3. Resize to 500x500px using CI4's Image library
4. Save to `public/assets/uploads/barang/{timestamp}_{filename}`
5. Store relative path in database (`foto_barang` column)

---

## 10. Views Structure

```
app/Views/
├── layouts/
│   ├── main.php              ← Fixed sidebar + navbar + content area
│   └── auth.php              ← Centered card for login/register
├── auth/
│   ├── login.php             ← Override Shield's login view
│   └── register.php          ← Override Shield's register view (admin only)
├── dashboard/
│   └── index.php             ← 3 stat cards + recent activity
├── kategori/
│   ├── index.php             ← Table listing + "Tambah" button
│   └── _form.php             ← Shared create/edit form partial
└── barang/
    ├── index.php             ← DataTable listing + search + "Tambah" button
    ├── create.php            ← Form: nama, kategori dropdown, harga, stok, foto
    ├── edit.php              ← Same form, pre-filled
    └── show.php              ← Detail: photo, info
```

### Dashboard View

3 stat cards (Total Barang, Kategori Aktif, Stok Kritis) + Stok Kritis alert table.

### Barang Index

DataTable with columns: SKU, Nama, Stok, Harga Jual, Aksi. Badge indicators: Aman (green), Kritis (yellow, stok < minimum), Habis (red, stok = 0).

### Barang Form

Fields: Kode SKU (auto-generated, read-only), Nama Barang, Kategori (dropdown), Harga Beli, Harga Jual, Stok, Stok Minimum, Satuan (dropdown), Foto Barang (file upload with preview).

---

## 11. Error Handling

- Duplicate SKU → regenerate (safe, shouldn't happen normally)
- Category in use → block delete with warning message
- Photo upload fails → save without photo, show warning
- Validation errors → redirect back with `session()->setFlashdata('errors', ...)`
- All flash messages displayed as Bootstrap alerts

---

## 12. Seed Data

### `KategoriSeeder` — 8 default categories:

1. Beras
2. Minyak
3. Gula
4. Tepung
5. Minuman
6. Snack
7. Bumbu Dapur
8. Kebersihan

### `BarangSeeder` — 20 sample products (optional, for development)

---

## 13. Verification Checklist

| Step | Action | Expected Result |
|---|---|---|
| 1 | `composer require codeigniter4/shield` | Shield installed |
| 2 | `php spark shield:install` | Auth tables created |
| 3 | `cp env .env` + configure DB | App connects to MySQL |
| 4 | `php spark migrate` | 3 tables created + admin user seeded |
| 5 | `php spark serve` | Dev server runs at localhost:8080 |
| 6 | Visit `/login` | Bootstrap 5 login form visible |
| 7 | Login as `admin` / `admin123` | Redirects to dashboard |
| 8 | Dashboard shows stat cards | Total barang, kategori, stok kritis |
| 9 | Navigate to `/kategori` | Category list page loads |
| 10 | Create/edit/delete kategori | CRUD works, flash messages appear |
| 11 | Navigate to `/barang` | Product list page loads |
| 12 | Create barang with photo | SKU auto-generated, photo uploaded & resized |
| 13 | Edit barang | Form pre-filled, photo replaceable |
| 14 | Delete barang | Confirmation modal, record deleted |
| 15 | Check `public/assets/uploads/barang/` | Photo file exists, resized to 500x500 |

---

*Spec written for Phase 1-2 implementation of Sistem Informasi Penjualan Toko Sembako Sinar Laris.*
