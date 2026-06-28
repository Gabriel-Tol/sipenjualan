<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Barang Masuk<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
    <h1 style="font-family:var(--font-serif);font-size:1.75rem;font-weight:600;color:var(--text-primary)">Barang Masuk</h1>
    <a href="/barang-masuk/create" class="btn-primary">
        <i class="ph ph-package-plus"></i> Tambah Penerimaan
    </a>
</div>

<div class="card" style="padding:0;overflow:hidden">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:48px;text-align:center">#</th>
                <th>No Penerimaan</th>
                <th>Supplier</th>
                <th>Tanggal</th>
                <th style="text-align:right">Total Nilai</th>
                <th style="width:80px;text-align:center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($barangMasuk)): ?>
                <tr>
                    <td colspan="6" style="text-align:center;padding:3rem 1rem;color:var(--text-tertiary)">
                        Belum ada data penerimaan barang.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($barangMasuk as $i => $item): ?>
                <tr>
                    <td style="text-align:center;color:var(--text-tertiary)"><?= $i + 1 ?></td>
                    <td>
                        <code style="font-family:monospace;font-size:0.8125rem;background:var(--bg-subtle);padding:0.125rem 0.375rem;border-radius:var(--radius-sm)"><?= esc($item['no_penerimaan']) ?></code>
                    </td>
                    <td><?= esc($item['nama_supplier'] ?? '-') ?></td>
                    <td style="color:var(--text-secondary)"><?= date('d M Y', strtotime($item['tanggal_masuk'])) ?></td>
                    <td style="text-align:right;font-variant-numeric:tabular-nums">Rp <?= number_format($item['total_nilai'], 0, ',', '.') ?></td>
                    <td style="text-align:center">
                        <a href="/barang-masuk/<?= $item['id'] ?>" class="btn-icon" title="Lihat Detail">
                            <i class="ph ph-eye"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
