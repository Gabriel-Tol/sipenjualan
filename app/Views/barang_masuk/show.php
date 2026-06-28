<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Detail Penerimaan Barang<?= $this->endSection() ?>

<?= $this->section('content') ?>

<a href="/barang-masuk" style="display:inline-flex;align-items:center;gap:0.5rem;font-size:0.875rem;color:var(--text-secondary);text-decoration:none;margin-bottom:1.5rem;transition:color 150ms ease" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-secondary)'">
    <i class="ph ph-arrow-left"></i> Kembali ke Daftar Barang Masuk
</a>

<div class="card" style="margin-bottom:1.5rem">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:1.5rem">
        <div>
            <h1 style="font-family:var(--font-serif);font-size:1.5rem;font-weight:700;color:var(--text-primary);margin:0 0 0.25rem 0">
                Detail Penerimaan
            </h1>
            <code style="font-family:monospace;font-size:0.875rem;color:var(--text-tertiary)"><?= esc($barangMasuk['no_penerimaan']) ?></code>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.5rem;padding-top:1rem;border-top:1px solid var(--border-light)">
        <div>
            <span style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);font-weight:500;display:block;margin-bottom:0.375rem">Supplier</span>
            <span style="font-size:0.9375rem;color:var(--text-primary);font-weight:500"><?= esc($barangMasuk['nama_supplier'] ?? '-') ?></span>
        </div>
        <div>
            <span style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);font-weight:500;display:block;margin-bottom:0.375rem">Tanggal Penerimaan</span>
            <span style="font-size:0.9375rem;color:var(--text-primary);font-weight:500"><?= date('d M Y', strtotime($barangMasuk['tanggal_masuk'])) ?></span>
        </div>
        <div>
            <span style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);font-weight:500;display:block;margin-bottom:0.375rem">Total Nilai</span>
            <span style="font-size:0.9375rem;color:var(--text-primary);font-weight:600;font-variant-numeric:tabular-nums">Rp <?= number_format($barangMasuk['total_nilai'], 0, ',', '.') ?></span>
        </div>
    </div>

    <?php if (!empty($barangMasuk['keterangan'])): ?>
    <div style="margin-top:1.25rem;padding-top:1rem;border-top:1px solid var(--border-light)">
        <span style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-secondary);font-weight:500;display:block;margin-bottom:0.375rem">Keterangan</span>
        <span style="font-size:0.875rem;color:var(--text-primary)"><?= esc($barangMasuk['keterangan']) ?></span>
    </div>
    <?php endif; ?>
</div>

<div class="card" style="padding:0;overflow:hidden">
    <div style="padding:1.25rem 1.5rem;border-bottom:1px solid var(--border-light)">
        <h2 style="font-family:var(--font-serif);font-size:1.125rem;font-weight:600;color:var(--text-primary);margin:0">Detail Items</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:48px;text-align:center">#</th>
                <th>Kode SKU</th>
                <th>Nama Barang</th>
                <th style="text-align:right">Harga Beli</th>
                <th style="text-align:center">Jumlah</th>
                <th style="text-align:right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($details)): ?>
                <tr>
                    <td colspan="6" style="text-align:center;padding:2rem 1rem;color:var(--text-tertiary)">
                        Tidak ada detail item.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($details as $i => $detail): ?>
                <tr>
                    <td style="text-align:center;color:var(--text-tertiary)"><?= $i + 1 ?></td>
                    <td>
                        <code style="font-family:monospace;font-size:0.8125rem;background:var(--bg-subtle);padding:0.125rem 0.375rem;border-radius:var(--radius-sm)"><?= esc($detail['kode_sku']) ?></code>
                    </td>
                    <td><?= esc($detail['nama_barang']) ?></td>
                    <td style="text-align:right;font-variant-numeric:tabular-nums">Rp <?= number_format($detail['harga_beli'], 0, ',', '.') ?></td>
                    <td style="text-align:center"><?= $detail['jumlah'] ?></td>
                    <td style="text-align:right;font-variant-numeric:tabular-nums;font-weight:500">Rp <?= number_format($detail['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <?php if (!empty($details)): ?>
    <div style="display:flex;justify-content:flex-end;padding:1.25rem 1.5rem;border-top:1px solid var(--border-light)">
        <div style="text-align:right">
            <span style="font-size:0.8125rem;color:var(--text-secondary);display:block;margin-bottom:0.25rem">Total Nilai</span>
            <span style="font-size:1.25rem;font-weight:600;color:var(--text-primary);font-variant-numeric:tabular-nums">Rp <?= number_format($barangMasuk['total_nilai'], 0, ',', '.') ?></span>
        </div>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
