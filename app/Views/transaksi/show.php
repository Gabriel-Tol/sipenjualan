<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Detail Transaksi<?= $this->endSection() ?>

<?= $this->section('content') ?>
<a href="/transaksi" style="display:inline-flex;align-items:center;gap:0.375rem;font-size:0.875rem;color:var(--text-secondary);text-decoration:none;margin-bottom:1.5rem;transition:color 150ms ease" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-secondary)'">
    <i class="ph ph-arrow-left"></i> Kembali ke Riwayat
</a>

<div class="card" style="margin-bottom:1.5rem">
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:1rem">
        <div>
            <h2 style="font-size:1.125rem;font-weight:600;color:var(--text-primary);margin-bottom:0.375rem">Transaksi <?= esc($trx['no_transaksi']) ?></h2>
            <p style="font-size:0.875rem;color:var(--text-secondary)">
                <?= date('d M Y H:i', strtotime($trx['tanggal_transaksi'])) ?>
            </p>
        </div>
        <div style="text-align:right">
            <p style="font-size:0.8125rem;color:var(--text-secondary);margin-bottom:0.25rem">Kasir</p>
            <p style="font-size:0.9375rem;font-weight:500;color:var(--text-primary)"><?= esc($trx['kasir'] ?? '-') ?></p>
        </div>
    </div>
</div>

<div class="card" style="padding:0;overflow:hidden;margin-bottom:1.5rem">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:48px;text-align:center">#</th>
                <th>Nama Barang</th>
                <th style="text-align:right">Harga</th>
                <th style="text-align:center">Jumlah</th>
                <th style="text-align:right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $i => $item): ?>
            <tr>
                <td style="text-align:center;color:var(--text-tertiary)"><?= $i + 1 ?></td>
                <td><?= esc($item['nama_barang']) ?></td>
                <td style="text-align:right;font-variant-numeric:tabular-nums">Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                <td style="text-align:center"><?= $item['jumlah'] ?></td>
                <td style="text-align:right;font-variant-numeric:tabular-nums;font-weight:500">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="card" style="max-width:400px;margin-left:auto">
    <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem">
        <span style="font-size:0.875rem;color:var(--text-secondary)">Subtotal</span>
        <span style="font-size:0.875rem;font-variant-numeric:tabular-nums">Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></span>
    </div>
    <?php if ($trx['diskon'] > 0): ?>
    <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem">
        <span style="font-size:0.875rem;color:var(--accent-danger)">Diskon</span>
        <span style="font-size:0.875rem;color:var(--accent-danger);font-variant-numeric:tabular-nums">- Rp <?= number_format($trx['diskon'], 0, ',', '.') ?></span>
    </div>
    <?php endif; ?>
    <div style="border-top:1px solid var(--border-light);padding-top:0.75rem;margin-top:0.5rem">
        <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem">
            <span style="font-size:0.9375rem;font-weight:600;color:var(--text-primary)">Total Bayar</span>
            <span style="font-size:1.125rem;font-weight:600;color:var(--text-primary);font-variant-numeric:tabular-nums">Rp <?= number_format($trx['total_bayar'], 0, ',', '.') ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem">
            <span style="font-size:0.875rem;color:var(--text-secondary)">Uang Diterima</span>
            <span style="font-size:0.875rem;font-variant-numeric:tabular-nums">Rp <?= number_format($trx['uang_diterima'], 0, ',', '.') ?></span>
        </div>
        <div style="display:flex;justify-content:space-between">
            <span style="font-size:0.875rem;color:var(--text-secondary)">Kembalian</span>
            <span style="font-size:0.875rem;font-weight:500;color:var(--text-primary);font-variant-numeric:tabular-nums">Rp <?= number_format($trx['kembalian'], 0, ',', '.') ?></span>
        </div>
    </div>
</div>

<div style="margin-top:1.5rem;text-align:right">
    <a href="/transaksi/nota-pdf/<?= $trx['id'] ?>" class="btn-primary" target="_blank">
        <i class="ph ph-receipt"></i> Cetak Nota
    </a>
</div>
<?= $this->endSection() ?>
