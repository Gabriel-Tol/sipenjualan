<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: sans-serif; font-size: 10pt; color: #333; }
        .receipt { width: 100%; padding: 10px; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px dashed #333; padding-bottom: 10px; }
        .header h1 { font-size: 14pt; font-weight: bold; margin-bottom: 3px; }
        .header p { font-size: 8pt; color: #666; margin-bottom: 2px; }
        .info { margin-bottom: 10px; font-size: 9pt; }
        .info p { margin-bottom: 2px; }
        .divider { border-top: 1px dashed #999; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th { text-align: left; font-size: 8pt; color: #666; border-bottom: 1px solid #333; padding: 4px 0; text-transform: uppercase; }
        th:nth-child(3), th:nth-child(4) { text-align: right; }
        td { padding: 4px 0; font-size: 9pt; border-bottom: 1px dotted #ddd; }
        td:nth-child(3), td:nth-child(4) { text-align: right; font-variant-numeric: tabular-nums; }
        .summary { margin-top: 10px; }
        .summary table { border: none; }
        .summary td { border: none; padding: 2px 0; font-size: 9pt; }
        .summary td:first-child { color: #666; }
        .summary td:last-child { text-align: right; font-variant-numeric: tabular-nums; }
        .summary .total-row td { font-weight: bold; font-size: 10pt; border-top: 1px solid #333; padding-top: 5px; }
        .footer { text-align: center; margin-top: 20px; padding-top: 10px; border-top: 2px dashed #333; font-size: 8pt; color: #666; }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h1>TOKO SINAR LARIS</h1>
            <p>Jl. Contoh No. 123, Pontianak</p>
            <p>Telp: 0812-3456-7890</p>
        </div>

        <div class="info">
            <p><strong>No:</strong> <?= esc($trx['no_transaksi']) ?></p>
            <p><strong>Tgl:</strong> <?= date('d/m/Y H:i', strtotime($trx['tanggal_transaksi'])) ?></p>
            <p><strong>Kasir:</strong> <?= esc($trx['kasir'] ?? '-') ?></p>
        </div>

        <div class="divider"></div>

        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= esc($item['nama_barang']) ?></td>
                    <td style="text-align:center"><?= $item['jumlah'] ?></td>
                    <td><?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                    <td><?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="divider"></div>

        <div class="summary">
            <table>
                <tr>
                    <td>Subtotal</td>
                    <td>Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></td>
                </tr>
                <?php if ($trx['diskon'] > 0): ?>
                <tr>
                    <td>Diskon</td>
                    <td>- Rp <?= number_format($trx['diskon'], 0, ',', '.') ?></td>
                </tr>
                <?php endif; ?>
                <tr class="total-row">
                    <td>Total</td>
                    <td>Rp <?= number_format($trx['total_bayar'], 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td>Bayar</td>
                    <td>Rp <?= number_format($trx['uang_diterima'], 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td>Kembalian</td>
                    <td>Rp <?= number_format($trx['kembalian'], 0, ',', '.') ?></td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>Terima kasih atas kunjungan Anda!</p>
            <p>Barang yang sudah dibeli tidak dapat dikembalikan.</p>
        </div>
    </div>
</body>
</html>
