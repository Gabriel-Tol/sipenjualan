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
