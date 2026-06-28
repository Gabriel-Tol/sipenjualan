# Phase 1-2 Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a working CodeIgniter 4 app with Shield auth, fixed sidebar, and CRUD for Barang & Kategori.

**Architecture:** CI4 MVC with CodeIgniter Shield for auth, Bootstrap 5 via CDN for UI, MySQL 8 for storage. Fixed sidebar layout, resource routing for CRUD.

**Tech Stack:** PHP 8.2+, CodeIgniter 4.7+, CodeIgniter Shield, Bootstrap 5.3 (CDN), MySQL 8, GD/Imagick for image resize

## Global Constraints

- PHP 8.2+ required (intl, mbstring, mysqlnd extensions)
- Web root is `public/`, not project root
- MySQL 8 database `sipenjualan` via Laragon
- Shield handles auth routes (`/login`, `/register`, `/logout`)
- Admin credentials: `admin` / `admin123`
- SKU format: `BRG-YYYYMMDD-NNNN`
- Product photos: max 2MB, jpg/png/webp, resized to 500x500px
- All views use Bootstrap 5 via CDN

---

## File Structure

```
app/
├── Config/
│   ├── AuthGroups.php          ← Shield groups & permissions
│   └── Routes.php              ← Route definitions + filters
├── Controllers/
│   ├── BarangController.php    ← CRUD + search + file upload
│   ├── DashboardController.php ← Stats for dashboard
│   └── KategoriController.php  ← CRUD
├── Database/
│   ├── Migrations/
│   │   ├── 2026-06-27-000001_ExtendUsersTable.php
│   │   ├── 2026-06-27-000002_CreateKategoriBarangTable.php
│   │   └── 2026-06-27-000003_CreateBarangTable.php
│   └── Seeds/
│       └── KategoriSeeder.php
├── Models/
│   ├── BarangModel.php         ← SKU generation, search, stok kritis
│   └── KategoriBarangModel.php ← Standard CRUD
└── Views/
    ├── auth/
    │   └── login.php           ← Bootstrap 5 login form
    ├── barang/
    │   ├── _form.php           ← Shared create/edit form
    │   ├── create.php
    │   ├── edit.php
    │   ├── index.php
    │   └── show.php
    ├── dashboard/
    │   └── index.php           ← Stat cards + stok kritis
    ├── kategori/
    │   ├── _form.php
    │   └── index.php
    └── layouts/
        ├── auth.php            ← Centered card layout
        └── main.php            ← Fixed sidebar + navbar

public/assets/uploads/barang/   ← Product photo storage
```

---

### Task 1: Install Shield & Configure Environment

**Files:**
- Create: `.env` (copy from `env`)
- Modify: `composer.json` (Shield dependency added by composer)
- Modify: `app/Config/App.php` (baseURL)

**Interfaces:**
- Produces: Shield installed, `.env` configured, app accessible at `http://localhost:8080`

- [ ] **Step 1: Copy env to .env**

```bash
cp env .env
```

- [ ] **Step 2: Configure .env for MySQL**

Edit `.env` and set:
```ini
CI_ENVIRONMENT = production
app.baseURL = 'http://localhost:8080/'
database.default.hostname = localhost
database.default.database = sipenjualan
database.default.username = root
database.default.password = root
database.default.DBDriver = MySQLi
```

- [ ] **Step 3: Install CodeIgniter Shield**

```bash
composer require codeigniter4/shield
```

- [ ] **Step 4: Run Shield installer**

```bash
php spark shield:install
```

Select: `MySQLi` driver, run migrations, create default user.

- [ ] **Step 5: Verify Shield is working**

```bash
php spark serve
```

Visit `http://localhost:8080` — should see CI4 welcome page. Visit `http://localhost:8080/login` — should see Shield login form.

- [ ] **Step 6: Create upload directory**

```bash
mkdir -p public/assets/uploads/barang
```

- [ ] **Step 7: Commit**

```bash
git add .env composer.json composer.lock
git commit -m "feat: install codeigniter shield and configure environment"
```

---

### Task 2: Database Migrations

**Files:**
- Create: `app/Database/Migrations/2026-06-27-000001_ExtendUsersTable.php`
- Create: `app/Database/Migrations/2026-06-27-000002_CreateKategoriBarangTable.php`
- Create: `app/Database/Migrations/2026-06-27-000003_CreateBarangTable.php`

**Interfaces:**
- Produces: 3 migrations ready to run, admin user seeded

- [ ] **Step 1: Create ExtendUsersTable migration**

```bash
php spark make:migration ExtendUsersTable
```

- [ ] **Step 2: Write migration up() method**

```php
<?php

use CodeIgniter\Database\Migration;

class ExtendUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'nama_lengkap' => ['type' => 'VARCHAR', 'constraint' => 100, 'after' => 'password'],
            'role'         => ['type' => "ENUM('admin','pemilik')", 'default' => 'admin', 'after' => 'nama_lengkap'],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1, 'after' => 'role'],
        ]);

        // Insert default admin user
        $this->db->table('users')->insert([
            'username'     => 'admin',
            'email'        => 'admin@sinarlaris.com',
            'password'     => password_hash('admin123', PASSWORD_BCRYPT),
            'nama_lengkap' => 'Administrator',
            'role'         => 'admin',
            'is_active'    => 1,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['nama_lengkap', 'role', 'is_active']);
    }
}
```

- [ ] **Step 3: Create KategoriBarangTable migration**

```bash
php spark make:migration CreateKategoriBarangTable
```

- [ ] **Step 4: Write migration up() method**

```php
<?php

use CodeIgniter\Database\Migration;

class CreateKategoriBarangTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'auto_increment' => true],
            'nama_kategori' => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'deskripsi'    => ['type' => 'TEXT', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('kategori_barang');
    }

    public function down()
    {
        $this->forge->dropTable('kategori_barang');
    }
}
```

- [ ] **Step 5: Create BarangTable migration**

```bash
php spark make:migration CreateBarangTable
```

- [ ] **Step 6: Write migration up() method**

```php
<?php

use CodeIgniter\Database\Migration;

class CreateBarangTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'auto_increment' => true],
            'kode_sku'      => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'nama_barang'   => ['type' => 'VARCHAR', 'constraint' => 150],
            'kategori_id'   => ['type' => 'INT', 'constraint' => 11],
            'harga_beli'    => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'harga_jual'    => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'stok'          => ['type' => 'INT', 'default' => 0],
            'stok_minimum'  => ['type' => 'INT', 'default' => 0],
            'satuan'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'foto_barang'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('kategori_id', 'kategori_barang', 'id', 'RESTRICT');
        $this->forge->createTable('barang');
    }

    public function down()
    {
        $this->forge->dropTable('barang');
    }
}
```

- [ ] **Step 7: Run all migrations**

```bash
php spark migrate
```

Expected: All 3 migrations run successfully.

- [ ] **Step 8: Verify admin user exists**

```bash
php spark db:table users
```

Expected: Table shows 1 row with username `admin`.

- [ ] **Step 9: Commit**

```bash
git add app/Database/
git commit -m "feat: add database migrations for users, kategori, barang"
```

---

### Task 3: Shield Groups & Routes Configuration

**Files:**
- Modify: `app/Config/AuthGroups.php` (groups + permissions)
- Modify: `app/Config/Routes.php` (protected routes)

**Interfaces:**
- Produces: Two Shield groups (admin, pemilik), all routes protected

- [ ] **Step 1: Read current AuthGroups.php**

```bash
cat app/Config/AuthGroups.php
```

- [ ] **Step 2: Configure groups and permissions**

Replace the `$groups` and `$permissions` arrays in `app/Config/AuthGroups.php`:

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

- [ ] **Step 3: Assign admin group to default user**

```php
// Run in spark console: php spark
// Or create a one-time migration/seeder
use CodeIgniter\Shield\Entities\User;
$auth = service('auth');
$user = $auth->userModel()->findByUsername('admin');
$user->addGroup('admin');
```

- [ ] **Step 4: Configure Routes.php**

Replace `app/Config/Routes.php` with:

```php
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Dashboard — accessible by all authenticated users
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'DashboardController::index');

    // Kategori — admin only
    $routes->resource('kategori', ['filter' => 'permission:admin-access']);

    // Barang — admin only
    $routes->resource('barang', ['filter' => 'permission:admin-access']);
    $routes->get('barang/search', 'BarangController::search');
});
```

- [ ] **Step 5: Commit**

```bash
git add app/Config/AuthGroups.php app/Config/Routes.php
git commit -m "feat: configure shield groups, permissions, and routes"
```

---

### Task 4: Layout Views (main.php + auth.php)

**Files:**
- Create: `app/Views/layouts/main.php`
- Create: `app/Views/layouts/auth.php`

**Interfaces:**
- Consumes: Bootstrap 5 CDN
- Produces: Two layout files for view inheritance

- [ ] **Step 1: Create main.php layout**

Create `app/Views/layouts/main.php`:

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> — Toko Sinar Laris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar { width: 250px; min-height: 100vh; background: #343a40; position: fixed; top: 0; left: 0; z-index: 100; }
        .sidebar .nav-link { color: rgba(255,255,255,.75); padding: 0.75rem 1.25rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,.1); }
        .sidebar .nav-link i { width: 24px; text-align: center; margin-right: 0.5rem; }
        .sidebar .brand { padding: 1.25rem; color: #fff; font-size: 1.1rem; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,.1); }
        .content { margin-left: 250px; padding: 0; }
        .topbar { background: #fff; border-bottom: 1px solid #dee2e6; padding: 0.75rem 1.5rem; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar d-flex flex-column">
        <div class="brand">
            <i class="bi bi-shop"></i> Toko Sinar Laris
        </div>
        <ul class="nav flex-column mt-2">
            <li class="nav-item">
                <a class="nav-link <?= uri_string() === '' ? 'active' : '' ?>" href="/">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= str_starts_with(uri_string(), 'barang') ? 'active' : '' ?>" href="/barang">
                    <i class="bi bi-box-seam"></i> Barang
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= str_starts_with(uri_string(), 'kategori') ? 'active' : '' ?>" href="/kategori">
                    <i class="bi bi-tags"></i> Kategori
                </a>
            </li>
        </ul>
        <div class="mt-auto p-3 border-top border-secondary">
            <div class="d-flex align-items-center mb-2">
                <i class="bi bi-person-circle text-white me-2"></i>
                <span class="text-white small"><?= session()->get('nama_lengkap') ?? 'Admin' ?></span>
            </div>
            <a href="/logout" class="btn btn-sm btn-outline-light w-100">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </div>
    </nav>

    <!-- Content -->
    <div class="content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><?= $this->renderSection('title') ?? 'Dashboard' ?></h5>
            <span class="text-muted small"><?= date('d M Y') ?></span>
        </div>
        <div class="p-4">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
```

- [ ] **Step 2: Create auth.php layout**

Create `app/Views/layouts/auth.php`:

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Toko Sinar Laris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">
    <div class="w-100" style="max-width: 400px;">
        <?= $this->renderSection('content') ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```

- [ ] **Step 3: Commit**

```bash
git add app/Views/layouts/
git commit -m "feat: add main and auth layout views with Bootstrap 5"
```

---

### Task 5: KategoriBarangModel + KategoriController

**Files:**
- Create: `app/Models/KategoriBarangModel.php`
- Create: `app/Controllers/KategoriController.php`
- Create: `app/Views/kategori/index.php`
- Create: `app/Views/kategori/_form.php`

**Interfaces:**
- Consumes: `kategori_barang` table (Task 2)
- Produces: `KategoriBarangModel`, `KategoriController` with full CRUD

- [ ] **Step 1: Create KategoriBarangModel**

```bash
php spark make:model KategoriBarang
```

- [ ] **Step 2: Write model**

```php
<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriBarangModel extends Model
{
    protected $table = 'kategori_barang';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_kategori', 'deskripsi', 'created_at'];
    protected $useTimestamps = false;

    public function getKategoriCount(): int
    {
        return $this->countAllResults();
    }
}
```

- [ ] **Step 3: Create KategoriController**

```bash
php spark make:controller KategoriController
```

- [ ] **Step 4: Write controller**

```php
<?php

namespace App\Controllers;

use App\Models\KategoriBarangModel;

class KategoriController extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriBarangModel();
    }

    public function index()
    {
        $data = [
            'kategori' => $this->kategoriModel->findAll(),
            'title'    => 'Daftar Kategori',
        ];
        return view('kategori/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Kategori'];
        return view('kategori/_form', $data);
    }

    public function store()
    {
        $rules = [
            'nama_kategori' => 'required|min_length[2]|max_length[100]|is_unique[kategori_barang.nama_kategori]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->listErrors());
        }

        $this->kategoriModel->save([
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = $this->kategoriModel->find($id);
        if (!$kategori) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $data = [
            'kategori' => $kategori,
            'title'    => 'Edit Kategori',
        ];
        return view('kategori/_form', $data);
    }

    public function update($id)
    {
        $kategori = $this->kategoriModel->find($id);
        if (!$kategori) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'nama_kategori' => "required|min_length[2]|max_length[100]|is_unique[kategori_barang.nama_kategori,id,{$id}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->listErrors());
        }

        $this->kategoriModel->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/kategori')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $kategori = $this->kategoriModel->find($id);
        if (!$kategori) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        // Check if kategori is used by any barang
        $barangModel = new \App\Models\BarangModel();
        if ($barangModel->where('kategori_id', $id)->countAllResults() > 0) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh barang.');
        }

        $this->kategoriModel->delete($id);
        return redirect()->to('/kategori')->with('success', 'Kategori berhasil dihapus.');
    }
}
```

- [ ] **Step 5: Create kategori index view**

Create `app/Views/kategori/index.php`:

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Daftar Kategori<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="/kategori/create" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Kategori
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kategori)): ?>
                    <tr><td colspan="4" class="text-center">Belum ada data kategori.</td></tr>
                <?php else: ?>
                    <?php foreach ($kategori as $i => $item): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= esc($item['nama_kategori']) ?></td>
                        <td><?= esc($item['deskripsi'] ?? '-') ?></td>
                        <td>
                            <a href="/kategori/<?= $item['id'] ?>/edit" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="/kategori/<?= $item['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
```

- [ ] **Step 6: Create kategori form partial**

Create `app/Views/kategori/_form.php`:

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-body">
        <?php if (session()->get('errors')): ?>
            <div class="alert alert-danger"><?= session()->get('errors') ?></div>
        <?php endif; ?>

        <form action="<?= isset($kategori) ? '/kategori/' . $kategori['id'] : '/kategori' ?>" method="POST">
            <?= csrf_field() ?>
            <?php if (isset($kategori)): ?>
                <input type="hidden" name="_method" value="PUT">
            <?php endif; ?>

            <div class="mb-3">
                <label for="nama_kategori" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_kategori" name="nama_kategori"
                       value="<?= esc($kategori['nama_kategori'] ?? old('nama_kategori')) ?>" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= esc($kategori['deskripsi'] ?? old('deskripsi')) ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Simpan
                </button>
                <a href="/kategori" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
```

- [ ] **Step 7: Test kategori CRUD**

```bash
php spark serve
```

Visit `http://localhost:8080/login`, login as `admin`/`admin123`, navigate to `/kategori`:
- Create a kategori (e.g., "Beras") → should redirect with success message
- Edit the kategori → should show pre-filled form
- Delete the kategori → should show confirmation

- [ ] **Step 8: Commit**

```bash
git add app/Models/KategoriBarangModel.php app/Controllers/KategoriController.php app/Views/kategori/
git commit -m "feat: add kategori CRUD (model, controller, views)"
```

---

### Task 6: BarangModel + BarangController

**Files:**
- Create: `app/Models/BarangModel.php`
- Create: `app/Controllers/BarangController.php`
- Create: `app/Views/barang/index.php`
- Create: `app/Views/barang/create.php`
- Create: `app/Views/barang/edit.php`
- Create: `app/Views/barang/show.php`
- Create: `app/Views/barang/_form.php`

**Interfaces:**
- Consumes: `barang` table (Task 2), `kategori_barang` table (Task 2)
- Produces: `BarangModel` with SKU generation, `BarangController` with file upload

- [ ] **Step 1: Create BarangModel**

```bash
php spark make:model Barang
```

- [ ] **Step 2: Write model with SKU generation**

```php
<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_sku', 'nama_barang', 'kategori_id', 'harga_beli', 'harga_jual',
        'stok', 'stok_minimum', 'satuan', 'foto_barang', 'is_active',
        'created_at', 'updated_at',
    ];
    protected $useTimestamps = false;

    protected function beforeInsert(array $data): array
    {
        if (empty($data['data']['kode_sku'])) {
            $data['data']['kode_sku'] = $this->generateKodeSKU();
        }
        return $data;
    }

    public function generateKodeSKU(): string
    {
        $today = date('Ymd');
        $prefix = "BRG-{$today}";

        $lastBarang = $this->select('kode_sku')
            ->like('kode_sku', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        if ($lastBarang) {
            $lastNumber = (int) substr($lastBarang['kode_sku'], -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getStokKritis()
    {
        return $this->where('stok <= stok_minimum')
            ->where('is_active', 1)
            ->findAll();
    }

    public function getStokKritisCount(): int
    {
        return $this->where('stok <= stok_minimum')
            ->where('is_active', 1)
            ->countAllResults();
    }

    public function search(string $keyword)
    {
        return $this->like('nama_barang', $keyword)
            ->orLike('kode_sku', $keyword)
            ->where('is_active', 1)
            ->findAll();
    }

    public function getBarangCount(): int
    {
        return $this->countAllResults();
    }
}
```

- [ ] **Step 3: Create BarangController**

```bash
php spark make:controller BarangController
```

- [ ] **Step 4: Write controller with file upload**

```php
<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriBarangModel;

class BarangController extends BaseController
{
    protected $barangModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->kategoriModel = new KategoriBarangModel();
    }

    public function index()
    {
        $data = [
            'barang' => $this->barangModel->findAll(),
            'title'  => 'Daftar Barang',
        ];
        return view('barang/index', $data);
    }

    public function create()
    {
        $data = [
            'kategori' => $this->kategoriModel->findAll(),
            'title'    => 'Tambah Barang',
        ];
        return view('barang/_form', $data);
    }

    public function store()
    {
        $rules = [
            'nama_barang'   => 'required|max_length[150]',
            'kategori_id'   => 'required|integer',
            'harga_beli'    => 'required|decimal|greater_than[0]',
            'harga_jual'    => 'required|decimal|greater_than[0]',
            'stok'          => 'required|integer|greater_than_equal[0]',
            'stok_minimum'  => 'required|integer|greater_than_equal[0]',
            'satuan'        => 'required|max_length[20]',
            'foto_barang'   => 'is_image[foto_barang]|max_size[foto_barang,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->listErrors());
        }

        $data = [
            'nama_barang'   => $this->request->getPost('nama_barang'),
            'kategori_id'   => $this->request->getPost('kategori_id'),
            'harga_beli'    => $this->request->getPost('harga_beli'),
            'harga_jual'    => $this->request->getPost('harga_jual'),
            'stok'          => $this->request->getPost('stok'),
            'stok_minimum'  => $this->request->getPost('stok_minimum'),
            'satuan'        => $this->request->getPost('satuan'),
            'is_active'     => 1,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        // Handle file upload
        $file = $this->request->getFile('foto_barang');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = time() . '_' . $file->getRandomName();
            $file->move('assets/uploads/barang', $newName);

            // Resize image
            $image = \Config\Services::image()
                ->withFile('assets/uploads/barang/' . $newName)
                ->fit(500, 500, 'center')
                ->save('assets/uploads/barang/' . $newName);

            $data['foto_barang'] = 'assets/uploads/barang/' . $newName;
        }

        $this->barangModel->save($data);
        return redirect()->to('/barang')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan.');
        }

        $data = [
            'barang' => $barang,
            'title'  => 'Detail Barang',
        ];
        return view('barang/show', $data);
    }

    public function edit($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan.');
        }

        $data = [
            'barang'   => $barang,
            'kategori' => $this->kategoriModel->findAll(),
            'title'    => 'Edit Barang',
        ];
        return view('barang/_form', $data);
    }

    public function update($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan.');
        }

        $rules = [
            'nama_barang'   => 'required|max_length[150]',
            'kategori_id'   => 'required|integer',
            'harga_beli'    => 'required|decimal|greater_than[0]',
            'harga_jual'    => 'required|decimal|greater_than[0]',
            'stok'          => 'required|integer|greater_than_equal[0]',
            'stok_minimum'  => 'required|integer|greater_than_equal[0]',
            'satuan'        => 'required|max_length[20]',
            'foto_barang'   => 'is_image[foto_barang]|max_size[foto_barang,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->listErrors());
        }

        $data = [
            'nama_barang'   => $this->request->getPost('nama_barang'),
            'kategori_id'   => $this->request->getPost('kategori_id'),
            'harga_beli'    => $this->request->getPost('harga_beli'),
            'harga_jual'    => $this->request->getPost('harga_jual'),
            'stok'          => $this->request->getPost('stok'),
            'stok_minimum'  => $this->request->getPost('stok_minimum'),
            'satuan'        => $this->request->getPost('satuan'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        // Handle file upload (replace old photo)
        $file = $this->request->getFile('foto_barang');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Delete old photo
            if ($barang['foto_barang'] && file_exists($barang['foto_barang'])) {
                unlink($barang['foto_barang']);
            }

            $newName = time() . '_' . $file->getRandomName();
            $file->move('assets/uploads/barang', $newName);

            // Resize
            $image = \Config\Services::image()
                ->withFile('assets/uploads/barang/' . $newName)
                ->fit(500, 500, 'center')
                ->save('assets/uploads/barang/' . $newName);

            $data['foto_barang'] = 'assets/uploads/barang/' . $newName;
        }

        $this->barangModel->update($id, $data);
        return redirect()->to('/barang')->with('success', 'Barang berhasil diperbarui.');
    }

    public function delete($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan.');
        }

        // Delete photo file
        if ($barang['foto_barang'] && file_exists($barang['foto_barang'])) {
            unlink($barang['foto_barang']);
        }

        $this->barangModel->delete($id);
        return redirect()->to('/barang')->with('success', 'Barang berhasil dihapus.');
    }

    public function search()
    {
        $keyword = $this->request->getGet('q');
        $results = $this->barangModel->search($keyword);
        return $this->response->setJSON($results);
    }
}
```

- [ ] **Step 5: Create barang index view**

Create `app/Views/barang/index.php`:

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Daftar Barang<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <input type="text" class="form-control" id="searchBarang" placeholder="Cari barang..." style="width: 300px;">
    </div>
    <a href="/barang/create" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Barang
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped" id="tabelBarang">
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>SKU</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Harga Jual</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($barang)): ?>
                    <tr><td colspan="6" class="text-center">Belum ada data barang.</td></tr>
                <?php else: ?>
                    <?php foreach ($barang as $i => $item): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><code><?= esc($item['kode_sku']) ?></code></td>
                        <td><?= esc($item['nama_barang']) ?></td>
                        <td>
                            <?php if ($item['stok'] == 0): ?>
                                <span class="badge bg-danger">Habis</span>
                            <?php elseif ($item['stok'] <= $item['stok_minimum']): ?>
                                <span class="badge bg-warning text-dark">Kritis (<?= $item['stok'] ?>)</span>
                            <?php else: ?>
                                <span class="badge bg-success">Aman (<?= $item['stok'] ?>)</span>
                            <?php endif; ?>
                        </td>
                        <td>Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?></td>
                        <td>
                            <a href="/barang/<?= $item['id'] ?>" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="/barang/<?= $item['id'] ?>/edit" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="/barang/<?= $item['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('searchBarang').addEventListener('keyup', function() {
    const keyword = this.value.toLowerCase();
    const rows = document.querySelectorAll('#tabelBarang tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
});
</script>
<?= $this->endSection() ?>
```

- [ ] **Step 6: Create barang form partial**

Create `app/Views/barang/_form.php`:

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-body">
        <?php if (session()->get('errors')): ?>
            <div class="alert alert-danger"><?= session()->get('errors') ?></div>
        <?php endif; ?>

        <form action="<?= isset($barang) ? '/barang/' . $barang['id'] : '/barang' ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <?php if (isset($barang)): ?>
                <input type="hidden" name="_method" value="PUT">
            <?php endif; ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode SKU</label>
                    <input type="text" class="form-control"
                           value="<?= esc($barang['kode_sku'] ?? 'Otomatis生成') ?>" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama_barang" name="nama_barang"
                           value="<?= esc($barang['nama_barang'] ?? old('nama_barang')) ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kategori_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select" id="kategori_id" name="kategori_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori as $kat): ?>
                            <option value="<?= $kat['id'] ?>"
                                <?= ($barang['kategori_id'] ?? old('kategori_id')) == $kat['id'] ? 'selected' : '' ?>>
                                <?= esc($kat['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                    <select class="form-select" id="satuan" name="satuan" required>
                        <option value="">-- Pilih Satuan --</option>
                        <?php foreach (['kg', 'liter', 'pcs', 'karton'] as $sat): ?>
                            <option value="<?= $sat ?>"
                                <?= ($barang['satuan'] ?? old('satuan')) == $sat ? 'selected' : '' ?>>
                                <?= ucfirst($sat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="harga_beli" class="form-label">Harga Beli <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="harga_beli" name="harga_beli"
                           value="<?= esc($barang['harga_beli'] ?? old('harga_beli')) ?>" min="0" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="harga_jual" class="form-label">Harga Jual <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="harga_jual" name="harga_jual"
                           value="<?= esc($barang['harga_jual'] ?? old('harga_jual')) ?>" min="0" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="stok" name="stok"
                           value="<?= esc($barang['stok'] ?? old('stok', '0')) ?>" min="0" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="stok_minimum" class="form-label">Stok Minimum <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="stok_minimum" name="stok_minimum"
                           value="<?= esc($barang['stok_minimum'] ?? old('stok_minimum', '0')) ?>" min="0" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="foto_barang" class="form-label">Foto Barang</label>
                    <input type="file" class="form-control" id="foto_barang" name="foto_barang" accept="image/*">
                    <?php if (isset($barang) && $barang['foto_barang']): ?>
                        <div class="mt-2">
                            <img src="/<?= esc($barang['foto_barang']) ?>" alt="Foto" width="100" height="100" style="object-fit:cover;" class="rounded">
                        </div>
                    <?php endif; ?>
                    <div id="previewContainer" class="mt-2"></div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Simpan
                </button>
                <a href="/barang" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('foto_barang').addEventListener('change', function(e) {
    const container = document.getElementById('previewContainer');
    container.innerHTML = '';
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(ev) {
            container.innerHTML = '<img src="' + ev.target.result + '" width="100" height="100" style="object-fit:cover;" class="rounded">';
        };
        reader.readAsDataURL(file);
    }
});
</script>
<?= $this->endSection() ?>
```

- [ ] **Step 7: Create barang show view**

Create `app/Views/barang/show.php`:

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Detail Barang<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <?php if ($barang['foto_barang']): ?>
                    <img src="/<?= esc($barang['foto_barang']) ?>" alt="Foto Barang" class="img-fluid rounded" style="max-height: 300px; object-fit:cover;">
                <?php else: ?>
                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><?= esc($barang['nama_barang']) ?></h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr><th width="150">SKU</th><td><code><?= esc($barang['kode_sku']) ?></code></td></tr>
                    <tr><th>Kategori</th><td><?= esc($barang['kategori_id']) ?></td></tr>
                    <tr><th>Harga Beli</th><td>Rp <?= number_format($barang['harga_beli'], 0, ',', '.') ?></td></tr>
                    <tr><th>Harga Jual</th><td>Rp <?= number_format($barang['harga_jual'], 0, ',', '.') ?></td></tr>
                    <tr><th>Stok</th>
                        <td>
                            <?php if ($barang['stok'] == 0): ?>
                                <span class="badge bg-danger">Habis</span>
                            <?php elseif ($barang['stok'] <= $barang['stok_minimum']): ?>
                                <span class="badge bg-warning text-dark">Kritis (<?= $barang['stok'] ?>)</span>
                            <?php else: ?>
                                <span class="badge bg-success">Aman (<?= $barang['stok'] ?>)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr><th>Stok Minimum</th><td><?= $barang['stok_minimum'] ?></td></tr>
                    <tr><th>Satuan</th><td><?= esc($barang['satuan']) ?></td></tr>
                </table>
                <div class="d-flex gap-2">
                    <a href="/barang/<?= $barang['id'] ?>/edit" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="/barang" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
```

- [ ] **Step 8: Test barang CRUD**

```bash
php spark serve
```

Login as `admin`/`admin123`, navigate to `/barang`:
- Create a barang with photo → SKU auto-generated, photo resized
- View barang detail → photo displayed
- Edit barang → form pre-filled
- Delete barang → record deleted, photo removed

- [ ] **Step 9: Commit**

```bash
git add app/Models/BarangModel.php app/Controllers/BarangController.php app/Views/barang/
git commit -m "feat: add barang CRUD (model, controller, views, file upload)"
```

---

### Task 7: KategoriSeeder + DashboardController

**Files:**
- Create: `app/Database/Seeds/KategoriSeeder.php`
- Create: `app/Controllers/DashboardController.php`
- Create: `app/Views/dashboard/index.php`
- Modify: `app/Config/Routes.php` (verify dashboard route)

**Interfaces:**
- Consumes: `kategori_barang` table, `barang` table
- Produces: Seed data, dashboard with stat cards

- [ ] **Step 1: Create KategoriSeeder**

```bash
php spark make:seeder Kategori
```

- [ ] **Step 2: Write seeder**

```php
<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $kategori = [
            ['nama_kategori' => 'Beras',       'deskripsi' => 'Berbagai jenis beras',     'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Minyak',      'deskripsi' => 'Minyak goreng',            'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Gula',        'deskripsi' => 'Gula pasir dan gula merah', 'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Tepung',      'deskripsi' => 'Berbagai jenis tepung',    'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Minuman',     'deskripsi' => 'Minuman kemasan',           'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Snack',       'deskripsi' => 'Makanan ringan',            'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Bumbu Dapur', 'deskripsi' => 'Bumbu masak',              'created_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Kebersihan',  'deskripsi' => 'Produk kebersihan',         'created_at' => date('Y-m-d H:i:s')],
        ];

        $this->db->table('kategori_barang')->insertBatch($kategori);
    }
}
```

- [ ] **Step 3: Run seeder**

```bash
php spark db:seed KategoriSeeder
```

- [ ] **Step 4: Create DashboardController**

```bash
php spark make:controller DashboardController
```

- [ ] **Step 5: Write controller**

```php
<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriBarangModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $barangModel = new BarangModel();
        $kategoriModel = new KategoriBarangModel();

        $data = [
            'title'           => 'Dashboard',
            'totalBarang'     => $barangModel->getBarangCount(),
            'stokKritisCount' => $barangModel->getStokKritisCount(),
            'stokKritis'      => $barangModel->getStokKritis(),
            'kategoriCount'   => $kategoriModel->getKategoriCount(),
        ];

        return view('dashboard/index', $data);
    }
}
```

- [ ] **Step 6: Create dashboard view**

Create `app/Views/dashboard/index.php`:

```php
<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Barang</h6>
                        <h2 class="mb-0"><?= $totalBarang ?></h2>
                    </div>
                    <i class="bi bi-box-seam" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Kategori Aktif</h6>
                        <h2 class="mb-0"><?= $kategoriCount ?></h2>
                    </div>
                    <i class="bi bi-tags" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Stok Kritis</h6>
                        <h2 class="mb-0"><?= $stokKritisCount ?></h2>
                    </div>
                    <i class="bi bi-exclamation-triangle" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($stokKritis)): ?>
<div class="card border-danger">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Peringatan Stok Kritis</h5>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Stok Minimum</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stokKritis as $item): ?>
                <tr>
                    <td><code><?= esc($item['kode_sku']) ?></code></td>
                    <td><?= esc($item['nama_barang']) ?></td>
                    <td><span class="badge bg-danger"><?= $item['stok'] ?></span></td>
                    <td><?= $item['stok_minimum'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="card">
    <div class="card-body text-center text-muted py-5">
        <i class="bi bi-check-circle" style="font-size: 3rem;"></i>
        <p class="mt-2">Semua stok barang dalam kondisi aman.</p>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
```

- [ ] **Step 7: Test dashboard**

```bash
php spark serve
```

Login as `admin`/`admin123` → should see dashboard with 3 stat cards and (empty) stok kritis table.

- [ ] **Step 8: Commit**

```bash
git add app/Database/Seeds/KategoriSeeder.php app/Controllers/DashboardController.php app/Views/dashboard/
git commit -m "feat: add dashboard with stat cards and kategori seeder"
```

---

### Task 8: Custom Shield Login View

**Files:**
- Create: `app/Views/Auth/login.php` (override Shield's view)

**Interfaces:**
- Consumes: Shield's auth system
- Produces: Bootstrap 5 styled login form

- [ ] **Step 1: Publish Shield views**

```bash
php spark shield:publish views
```

- [ ] **Step 2: Customize login view**

Edit `app/Views/Auth/login.php` with Bootstrap 5 styling:

```php
<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="card shadow">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <i class="bi bi-shop" style="font-size: 3rem; color: #0d6efd;"></i>
            <h4 class="mt-2">Toko Sinar Laris</h4>
            <p class="text-muted">Silakan masuk ke akun Anda</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <form action="<?= url_to('auth-action-login') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="email" class="form-label">Email atau Username</label>
                <input type="text" class="form-control" id="email" name="email"
                       value="<?= old('email') ?>" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
```

- [ ] **Step 3: Test login flow**

```bash
php spark serve
```

Visit `http://localhost:8080/login` → should see styled login form. Login as `admin`/`admin123` → should redirect to dashboard.

- [ ] **Step 4: Commit**

```bash
git add app/Views/Auth/
git commit -m "feat: customize shield login view with Bootstrap 5"
```

---

### Task 9: Final Verification

**Files:** None (verification only)

**Interfaces:**
- Consumes: All previous tasks
- Produces: Verified working application

- [ ] **Step 1: Reset database and run fresh migrations**

```bash
php spark migrate:fresh
php spark db:seed KategoriSeeder
```

- [ ] **Step 2: Start dev server**

```bash
php spark serve
```

- [ ] **Step 3: Test complete flow**

1. Visit `http://localhost:8080/login`
2. Login as `admin` / `admin123`
3. Dashboard shows stat cards (0 barang, 8 kategori, 0 stok kritis)
4. Navigate to `/kategori` → create, edit, delete a kategori
5. Navigate to `/barang` → create a barang with photo, verify SKU auto-generated
6. View barang detail → photo displayed correctly
7. Edit barang → form pre-filled
8. Delete barang → record and photo removed
9. Check `public/assets/uploads/barang/` → photo file exists after creation

- [ ] **Step 4: Commit final state**

```bash
git add -A
git commit -m "feat: complete Phase 1-2 — setup, auth, and master data CRUD"
```

---

*Plan complete. Phase 1-2 delivers: Shield auth, fixed sidebar, Kategori CRUD, Barang CRUD with photo upload, dashboard with stat cards.*
