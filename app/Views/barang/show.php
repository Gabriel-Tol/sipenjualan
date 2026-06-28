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
                    <tr><th>Kategori</th><td><?= esc($kategori['nama_kategori'] ?? '-') ?></td></tr>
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
