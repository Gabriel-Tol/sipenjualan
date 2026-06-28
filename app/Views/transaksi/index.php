<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Riwayat Transaksi<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
    <h1 style="font-family:var(--font-serif);font-size:1.75rem;font-weight:600;color:var(--text-primary)">Riwayat Transaksi</h1>
    <a href="/transaksi/pos" class="btn-primary">
        <i class="ph ph-plus"></i> Transaksi Baru
    </a>
</div>

<div class="card" style="padding:0;overflow:hidden">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:48px;text-align:center">#</th>
                <th>No. Transaksi</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th style="text-align:right">Total</th>
                <th style="text-align:right">Bayar</th>
                <th style="text-align:right">Kembalian</th>
                <th style="width:120px;text-align:center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transaksi)): ?>
                <tr>
                    <td colspan="8" style="text-align:center;padding:3rem 1rem;color:var(--text-tertiary)">
                        <i class="ph ph-receipt" style="font-size:2rem;display:block;margin-bottom:0.5rem"></i>
                        Belum ada transaksi.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($transaksi as $i => $trx): ?>
                <tr>
                    <td style="text-align:center;color:var(--text-tertiary)"><?= $i + 1 ?></td>
                    <td>
                        <code style="font-family:monospace;font-size:0.8125rem;background:var(--bg-subtle);padding:0.125rem 0.375rem;border-radius:var(--radius-sm)"><?= esc($trx['no_transaksi']) ?></code>
                    </td>
                    <td style="color:var(--text-secondary)"><?= date('d M Y H:i', strtotime($trx['tanggal_transaksi'])) ?></td>
                    <td><?= esc($trx['kasir'] ?? '-') ?></td>
                    <td style="text-align:right;font-variant-numeric:tabular-nums">Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></td>
                    <td style="text-align:right;font-variant-numeric:tabular-nums">Rp <?= number_format($trx['total_bayar'], 0, ',', '.') ?></td>
                    <td style="text-align:right;font-variant-numeric:tabular-nums">Rp <?= number_format($trx['kembalian'], 0, ',', '.') ?></td>
                    <td style="text-align:center">
                        <div style="display:flex;gap:0.375rem;justify-content:center">
                            <a href="/transaksi/<?= $trx['id'] ?>" class="btn-icon" title="Lihat Detail">
                                <i class="ph ph-eye"></i>
                            </a>
                            <a href="/transaksi/nota-pdf/<?= $trx['id'] ?>" class="btn-icon" title="Cetak Nota" target="_blank">
                                <i class="ph ph-receipt"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
