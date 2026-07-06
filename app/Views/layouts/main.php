<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> — Toko Sinar Laris</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #F7F6F3;
            --bg-card: #FFFFFF;
            --bg-sidebar: #FFFFFF;
            --bg-subtle: #F3F2EE;
            --text-primary: #111111;
            --text-secondary: #787774;
            --text-tertiary: #9C9A97;
            --text-inverse: #FFFFFF;
            --border-light: #EAEAEA;
            --border-medium: #D4D3D0;
            --accent-success: #2D6A4F;
            --accent-success-bg: #D8F3DC;
            --accent-warning: #BC6C25;
            --accent-warning-bg: #FEFAE0;
            --accent-danger: #9B2226;
            --accent-danger-bg: #FDE2E4;
            --accent-info: #457B9D;
            --accent-info-bg: #A8DADC;
            --font-serif: 'Playfair Display', Georgia, serif;
            --font-sans: 'Helvetica Neue', -apple-system, 'SF Pro Display', Arial, sans-serif;
            --radius-sm: 4px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --shadow-xs: 0 1px 2px rgba(0,0,0,0.04);
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            --transition-fast: 150ms ease;
            --transition-base: 250ms ease;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: var(--font-sans); background: var(--bg-primary); color: var(--text-primary); }

        /* Sidebar */
        .sidebar {
            position: fixed; top: 0; left: 0; z-index: 100;
            width: 240px; height: 100vh;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-light);
            display: flex; flex-direction: column;
            transition: transform var(--transition-base);
        }
        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid var(--border-light);
            display: flex; align-items: center; gap: 0.625rem;
        }
        .sidebar-brand span {
            font-family: var(--font-serif);
            font-size: 1.1rem; font-weight: 600;
            color: var(--text-primary);
        }
        .sidebar-nav { flex: 1; padding: 0.75rem 0; overflow-y: auto; }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.625rem 1.25rem;
            color: var(--text-secondary);
            text-decoration: none; font-size: 0.875rem;
            border-left: 2px solid transparent;
            transition: all var(--transition-fast);
        }
        .sidebar-nav a:hover {
            color: var(--text-primary);
            background: var(--bg-subtle);
        }
        .sidebar-nav a.active {
            color: var(--text-primary);
            background: var(--bg-subtle);
            border-left-color: var(--text-primary);
            font-weight: 500;
        }
        .sidebar-nav a i { font-size: 1.125rem; width: 1.25rem; text-align: center; }
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border-light);
        }

        /* Content */
        .content { margin-left: 240px; min-height: 100vh; }
        .topbar {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border-light);
            padding: 0.875rem 2rem;
            display: flex; justify-content: space-between; align-items: center;
        }
        .main-content { padding: 2rem; }

        /* Flash Messages */
        .flash-message {
            padding: 0.75rem 1rem;
            border-left: 3px solid;
            border-radius: var(--radius-sm);
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
            display: flex; align-items: center; justify-content: space-between;
            animation: fadeIn 300ms ease;
        }
        .flash-success { border-color: var(--accent-success); background: var(--accent-success-bg); color: var(--accent-success); }
        .flash-error { border-color: var(--accent-danger); background: var(--accent-danger-bg); color: var(--accent-danger); }
        .flash-message button { background: none; border: none; cursor: pointer; opacity: 0.6; color: inherit; }
        .flash-message button:hover { opacity: 1; }

        /* Buttons */
        .btn-primary {
            background: var(--text-primary); color: var(--text-inverse);
            border: none; border-radius: var(--radius-sm);
            padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 500;
            cursor: pointer; transition: opacity var(--transition-fast);
            display: inline-flex; align-items: center; gap: 0.5rem;
            text-decoration: none;
        }
        .btn-primary:hover { opacity: 0.85; }
        .btn-ghost {
            background: transparent; color: var(--text-secondary);
            border: 1px solid var(--border-medium); border-radius: var(--radius-sm);
            padding: 0.5rem 1rem; font-size: 0.875rem;
            cursor: pointer; transition: all var(--transition-fast);
            display: inline-flex; align-items: center; gap: 0.5rem;
            text-decoration: none;
        }
        .btn-ghost:hover { border-color: var(--text-primary); color: var(--text-primary); }
        .btn-icon {
            width: 36px; height: 36px; padding: 0;
            display: inline-flex; align-items: center; justify-content: center;
            background: transparent; border: 1px solid var(--border-light);
            border-radius: var(--radius-sm); cursor: pointer;
            color: var(--text-secondary); transition: all var(--transition-fast);
        }
        .btn-icon:hover { border-color: var(--text-primary); color: var(--text-primary); }
        .btn-icon.danger:hover { border-color: var(--accent-danger); color: var(--accent-danger); background: var(--accent-danger-bg); }

        /* Tables */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            text-align: left; padding: 0.75rem 1rem;
            font-size: 0.75rem; font-weight: 500;
            color: var(--text-secondary); text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--border-light);
        }
        .data-table td {
            padding: 0.75rem 1rem; font-size: 0.875rem;
            border-bottom: 1px solid var(--border-light);
        }
        .data-table tbody tr { transition: background var(--transition-fast); }
        .data-table tbody tr:hover { background: var(--bg-subtle); }

        /* Cards */
        .card {
            background: var(--bg-card); border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xs); padding: 1.5rem;
        }

        /* Form Elements */
        .form-group { margin-bottom: 1.25rem; }
        .form-label {
            display: block; margin-bottom: 0.375rem;
            font-size: 0.8125rem; font-weight: 500;
            color: var(--text-secondary);
        }
        .form-input, .form-select, .form-textarea {
            width: 100%; padding: 0.625rem 0.75rem;
            border: 1px solid var(--border-light);
            border-radius: var(--radius-sm);
            font-size: 0.875rem; color: var(--text-primary);
            background: var(--bg-card);
            transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
            font-family: var(--font-sans);
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none; border-color: var(--text-primary);
            box-shadow: 0 0 0 2px rgba(17,17,17,0.06);
        }
        .form-input:disabled, .form-select:disabled {
            background: var(--bg-subtle); color: var(--text-tertiary);
            cursor: not-allowed;
        }
        .form-textarea { resize: vertical; min-height: 80px; }

        /* Badges */
        .badge {
            display: inline-flex; align-items: center; gap: 0.375rem;
            font-size: 0.8125rem; font-weight: 500;
        }
        .badge-dot { width: 6px; height: 6px; border-radius: 50%; }
        .badge-success { color: var(--accent-success); }
        .badge-success .badge-dot { background: var(--accent-success); }
        .badge-warning { color: var(--accent-warning); }
        .badge-warning .badge-dot { background: var(--accent-warning); }
        .badge-danger { color: var(--accent-danger); }
        .badge-danger .badge-dot { background: var(--accent-danger); }

        /* Animations */
        @keyframes fadeIn { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeIn 400ms cubic-bezier(0.16, 1, 0.3, 1) both; }

        /* Mobile */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            <i class="ph ph-storefront" style="font-size:1.375rem;color:var(--text-primary)"></i>
            <span>Toko Sinar Laris</span>
        </div>
        <div class="sidebar-nav">
            <a href="/" class="<?= uri_string() === '' || uri_string() === '/' ? 'active' : '' ?>">
                <i class="ph ph-house"></i> Dashboard
            </a>
            <a href="/barang" class="<?= str_starts_with(uri_string(), 'barang') && !str_starts_with(uri_string(), 'barang-masuk') ? 'active' : '' ?>">
                <i class="ph ph-package"></i> Barang
            </a>
            <a href="/kategori" class="<?= str_starts_with(uri_string(), 'kategori') ? 'active' : '' ?>">
                <i class="ph ph-tag"></i> Kategori
            </a>
            <a href="/supplier" class="<?= str_starts_with(uri_string(), 'supplier') ? 'active' : '' ?>">
                <i class="ph ph-truck"></i> Supplier
            </a>
            <a href="/barang-masuk" class="<?= str_starts_with(uri_string(), 'barang-masuk') ? 'active' : '' ?>">
                <i class="ph ph-arrow-down"></i> Barang Masuk
            </a>
            <a href="/transaksi/pos" class="<?= str_starts_with(uri_string(), 'transaksi') ? 'active' : '' ?>">
                <i class="ph ph-cash-register"></i> Transaksi
            </a>
            <a href="/stok/mutasi" class="<?= str_starts_with(uri_string(), 'stok') ? 'active' : '' ?>">
                <i class="ph ph-arrows-clockwise"></i> Mutasi Stok
            </a>
        </div>
        <div class="sidebar-footer">
            <div class="flex items-center gap-2 mb-2">
                <div style="width:32px;height:32px;border-radius:50%;background:var(--bg-subtle);display:flex;align-items:center;justify-content:center">
                    <i class="ph ph-user" style="color:var(--text-secondary)"></i>
                </div>
                <span style="font-size:0.8125rem;color:var(--text-secondary)"><?= esc(session()->get('nama_lengkap') ?? 'Admin') ?></span>
            </div>
            <a href="/logout" style="display:flex;align-items:center;gap:0.5rem;font-size:0.8125rem;color:var(--text-tertiary);text-decoration:none;padding:0.375rem 0;transition:color 150ms ease" onmouseover="this.style.color='var(--accent-danger)'" onmouseout="this.style.color='var(--text-tertiary)'">
                <i class="ph ph-sign-out"></i> Logout
            </a>
        </div>
    </nav>

    <!-- Content -->
    <div class="content">
        <div class="topbar">
            <h1 style="font-family:var(--font-serif);font-size:1.25rem;font-weight:600;color:var(--text-primary)">
                <?= $this->renderSection('title') ?? 'Dashboard' ?>
            </h1>
            <span style="font-size:0.8125rem;color:var(--text-tertiary)"><?= date('d M Y') ?></span>
        </div>
        <div class="main-content">
            <?php $flashSuccess = session()->getFlashdata('success'); if (!empty($flashSuccess) && trim($flashSuccess) !== ''): ?>
                <div class="flash-message flash-success">
                    <span><?= esc($flashSuccess) ?></span>
                    <button onclick="this.parentElement.remove()" style="font-size:1.125rem;line-height:1">&times;</button>
                </div>
            <?php endif; ?>
            <?php $flashError = session()->getFlashdata('error'); if (!empty($flashError) && trim($flashError) !== ''): ?>
                <div class="flash-message flash-error">
                    <span><?= esc($flashError) ?></span>
                    <button onclick="this.parentElement.remove()" style="font-size:1.125rem;line-height:1">&times;</button>
                </div>
            <?php endif; ?>
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
