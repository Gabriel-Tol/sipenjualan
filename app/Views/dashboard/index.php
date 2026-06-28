<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Total Barang</h6>
                        <h2 class="mb-0"><?= $totalBarang ?></h2>
                    </div>
                    <i class="bi bi-box-seam" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Kategori Aktif</h6>
                        <h2 class="mb-0"><?= $kategoriCount ?></h2>
                    </div>
                    <i class="bi bi-tags" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Stok Kritis</h6>
                        <h2 class="mb-0"><?= $stokKritisCount ?></h2>
                    </div>
                    <i class="bi bi-exclamation-triangle" style="font-size: 2.5rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($stokKritis)): ?>
<div class="card border-danger">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Peringatan Stok Kritis</h5>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Stok Minimum</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stokKritis as $item): ?>
                <tr>
                    <td><code><?= esc($item['kode_sku']) ?></code></td>
                    <td><?= esc($item['nama_barang']) ?></td>
                    <td><span class="badge bg-danger"><?= $item['stok'] ?></span></td>
                    <td><?= $item['stok_minimum'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="card">
    <div class="card-body text-center text-muted py-5">
        <i class="bi bi-check-circle" style="font-size: 3rem;"></i>
        <p class="mt-2">Semua stok barang dalam kondisi aman.</p>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>