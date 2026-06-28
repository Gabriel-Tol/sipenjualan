<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Mutasi Stok<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
    <h1 style="font-family:var(--font-serif);font-size:1.75rem;font-weight:600;color:var(--text-primary)">Mutasi Stok</h1>
</div>

<div class="card" style="padding:0;overflow:hidden">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:48px;text-align:center">#</th>
                <th>Waktu</th>
                <th>Barang</th>
                <th style="text-align:center">Jenis</th>
                <th style="text-align:center">Jumlah</th>
                <th style="text-align:center">Stok Sebelum</th>
                <th style="text-align:center">Stok Sesudah</th>
                <th>Referensi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($mutasi)): ?>
                <tr>
                    <td colspan="8" style="text-align:center;padding:3rem 1rem;color:var(--text-tertiary)">
                        <i class="ph ph-arrows-clockwise" style="font-size:2rem;display:block;margin-bottom:0.5rem"></i>
                        Belum ada mutasi stok.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($mutasi as $i => $m): ?>
                <tr>
                    <td style="text-align:center;color:var(--text-tertiary)"><?= $i + 1 ?></td>
                    <td style="color:var(--text-secondary);font-size:0.8125rem"><?= date('d M Y H:i', strtotime($m['created_at'])) ?></td>
                    <td>
                        <div style="font-weight:500;color:var(--text-primary)"><?= esc($m['nama_barang']) ?></div>
                        <div style="font-size:0.75rem;color:var(--text-tertiary)"><?= esc($m['kode_sku']) ?></div>
                    </td>
                    <td style="text-align:center">
                        <?php if ($m['jenis_mutasi'] === 'masuk'): ?>
                            <span class="badge badge-success"><span class="badge-dot"></span> Masuk</span>
                        <?php else: ?>
                            <span class="badge badge-danger"><span class="badge-dot"></span> Keluar</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center;font-variant-numeric:tabular-nums"><?= $m['jumlah'] ?></td>
                    <td style="text-align:center;font-variant-numeric:tabular-nums"><?= $m['stok_sebelum'] ?></td>
                    <td style="text-align:center;font-variant-numeric:tabular-nums;font-weight:500"><?= $m['stok_sesudah'] ?></td>
                    <td>
                        <span style="font-size:0.8125rem;color:var(--text-secondary)">
                            <?= esc($m['referensi_tabel']) ?> #<?= $m['referensi_id'] ?>
                        </span>
                        <?php if (!empty($m['keterangan'])): ?>
                            <div style="font-size:0.75rem;color:var(--text-tertiary)"><?= esc($m['keterangan']) ?></div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
