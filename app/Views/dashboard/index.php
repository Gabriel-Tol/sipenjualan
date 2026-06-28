<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2rem; }
    .dashboard-grid { display: grid; grid-template-columns: 1fr 380px; gap: 1.5rem; }
    @media (max-width: 1024px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .dashboard-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>

<!-- Stat Cards -->
<div class="stats-grid fade-in">
    <div class="card" style="display:flex;align-items:flex-start;justify-content:space-between">
        <div>
            <div style="font-size:0.8125rem;color:var(--text-secondary);margin-bottom:0.5rem">Total Barang</div>
            <div style="font-size:2rem;font-weight:700;color:var(--text-primary);line-height:1"><?= $totalBarang ?></div>
        </div>
        <i class="ph ph-box" style="font-size:1.5rem;color:var(--text-tertiary)"></i>
    </div>

    <div class="card" style="display:flex;align-items:flex-start;justify-content:space-between">
        <div>
            <div style="font-size:0.8125rem;color:var(--text-secondary);margin-bottom:0.5rem">Stok Kritis</div>
            <div style="font-size:2rem;font-weight:700;color:var(--text-primary);line-height:1"><?= $stokKritisCount ?></div>
        </div>
        <div style="display:flex;align-items:center;gap:0.5rem">
            <span style="width:8px;height:8px;border-radius:50%;background:var(--accent-warning);display:inline-block"></span>
            <i class="ph ph-warning" style="font-size:1.5rem;color:var(--text-tertiary)"></i>
        </div>
    </div>

    <div class="card" style="display:flex;align-items:flex-start;justify-content:space-between">
        <div>
            <div style="font-size:0.8125rem;color:var(--text-secondary);margin-bottom:0.5rem">Transaksi Hari Ini</div>
            <div style="font-size:2rem;font-weight:700;color:var(--text-primary);line-height:1"><?= $transaksiHariIni ?? 0 ?></div>
        </div>
        <i class="ph ph-receipt" style="font-size:1.5rem;color:var(--text-tertiary)"></i>
    </div>

    <div class="card" style="display:flex;align-items:flex-start;justify-content:space-between">
        <div>
            <div style="font-size:0.8125rem;color:var(--text-secondary);margin-bottom:0.5rem">Total Kategori</div>
            <div style="font-size:2rem;font-weight:700;color:var(--text-primary);line-height:1"><?= $kategoriCount ?></div>
        </div>
        <i class="ph ph-tag" style="font-size:1.5rem;color:var(--text-tertiary)"></i>
    </div>
</div>

<!-- Two Column Layout -->
<div class="dashboard-grid fade-in">
    <!-- Barang Terbaru -->
    <div class="card" style="padding:0;overflow:hidden">
        <div style="padding:1.25rem 1.5rem;border-bottom:1px solid var(--border-light)">
            <h2 style="font-family:var(--font-serif);font-size:1.125rem;font-weight:600;color:var(--text-primary)">Barang Terbaru</h2>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th style="text-align:right">Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recentBarang)): ?>
                        <?php foreach ($recentBarang as $item): ?>
                            <tr>
                                <td><code style="font-size:0.8125rem;color:var(--text-secondary)"><?= esc($item['kode_sku']) ?></code></td>
                                <td style="color:var(--text-primary)"><?= esc($item['nama_barang']) ?></td>
                                <td style="color:var(--text-secondary)"><?= esc($item['kategori_nama'] ?? '-') ?></td>
                                <td style="text-align:right">
                                    <?php
                                    $stok = $item['stok'];
                                    $stokMin = $item['stok_minimum'];
                                    if ($stok <= 0):
                                    ?>
                                        <span class="badge badge-danger"><span class="badge-dot"></span> <?= $stok ?></span>
                                    <?php elseif ($stok <= $stokMin): ?>
                                        <span class="badge badge-warning"><span class="badge-dot"></span> <?= $stok ?></span>
                                    <?php else: ?>
                                        <span class="badge badge-success"><span class="badge-dot"></span> <?= $stok ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center;color:var(--text-tertiary);padding:2.5rem 1rem">Belum ada data barang</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Stok Kritis -->
    <div class="card" style="padding:0;overflow:hidden">
        <div style="padding:1.25rem 1.5rem;border-bottom:1px solid var(--border-light)">
            <h2 style="font-family:var(--font-serif);font-size:1.125rem;font-weight:600;color:var(--text-primary)">Stok Kritis</h2>
        </div>
        <div style="padding:0.5rem 0">
            <?php if (!empty($stokKritis)): ?>
                <?php foreach ($stokKritis as $item): ?>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:0.75rem 1.5rem;transition:background 150ms ease" onmouseover="this.style.background='var(--bg-subtle)'" onmouseout="this.style.background='transparent'">
                        <div style="display:flex;align-items:center;gap:0.75rem;min-width:0">
                            <span style="width:6px;height:6px;border-radius:50%;background:var(--accent-warning);flex-shrink:0"></span>
                            <div style="min-width:0">
                                <div style="font-size:0.875rem;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= esc($item['nama_barang']) ?></div>
                                <div style="font-size:0.75rem;color:var(--text-tertiary);margin-top:0.125rem"><?= esc($item['kode_sku']) ?></div>
                            </div>
                        </div>
                        <div style="font-size:0.875rem;font-weight:600;color:var(--accent-warning);flex-shrink:0;margin-left:1rem"><?= $item['stok'] ?></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="padding:2.5rem 1.5rem;text-align:center">
                    <i class="ph ph-check-circle" style="font-size:2rem;color:var(--accent-success);display:block;margin-bottom:0.75rem"></i>
                    <div style="font-size:0.875rem;color:var(--text-secondary)">Semua stok dalam kondisi aman</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
