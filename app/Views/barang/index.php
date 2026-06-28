<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Daftar Barang<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <input type="text" class="form-control" id="searchBarang" placeholder="Cari barang..." style="width: 300px;">
    </div>
    <a href="/barang/create" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Barang
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped" id="tabelBarang">
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>SKU</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Harga Jual</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($barang)): ?>
                    <tr><td colspan="6" class="text-center">Belum ada data barang.</td></tr>
                <?php else: ?>
                    <?php foreach ($barang as $i => $item): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><code><?= esc($item['kode_sku']) ?></code></td>
                        <td><?= esc($item['nama_barang']) ?></td>
                        <td>
                            <?php if ($item['stok'] == 0): ?>
                                <span class="badge bg-danger">Habis</span>
                            <?php elseif ($item['stok'] <= $item['stok_minimum']): ?>
                                <span class="badge bg-warning text-dark">Kritis (<?= $item['stok'] ?>)</span>
                            <?php else: ?>
                                <span class="badge bg-success">Aman (<?= $item['stok'] ?>)</span>
                            <?php endif; ?>
                        </td>
                        <td>Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?></td>
                        <td>
                            <a href="/barang/<?= $item['id'] ?>" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="/barang/<?= $item['id'] ?>/edit" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="/barang/<?= $item['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('searchBarang').addEventListener('keyup', function() {
    const keyword = this.value.toLowerCase();
    const rows = document.querySelectorAll('#tabelBarang tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
});
</script>
<?= $this->endSection() ?>
