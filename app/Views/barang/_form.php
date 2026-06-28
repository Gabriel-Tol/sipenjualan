<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-body">
        <?php if (session()->get('errors')): ?>
            <div class="alert alert-danger"><?= esc(session()->get('errors')) ?></div>
        <?php endif; ?>

        <form action="<?= isset($barang) ? '/barang/' . $barang['id'] : '/barang' ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <?php if (isset($barang)): ?>
                <input type="hidden" name="_method" value="PUT">
            <?php endif; ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode SKU</label>
                    <input type="text" class="form-control"
                           value="<?= esc($barang['kode_sku'] ?? 'Otomatis (Generate)') ?>" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama_barang" name="nama_barang"
                           value="<?= esc($barang['nama_barang'] ?? old('nama_barang')) ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kategori_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select" id="kategori_id" name="kategori_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori as $kat): ?>
                            <option value="<?= $kat['id'] ?>"
                                <?= ($barang['kategori_id'] ?? old('kategori_id')) == $kat['id'] ? 'selected' : '' ?>>
                                <?= esc($kat['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                    <select class="form-select" id="satuan" name="satuan" required>
                        <option value="">-- Pilih Satuan --</option>
                        <?php foreach (['kg', 'liter', 'pcs', 'karton'] as $sat): ?>
                            <option value="<?= $sat ?>"
                                <?= ($barang['satuan'] ?? old('satuan')) == $sat ? 'selected' : '' ?>>
                                <?= ucfirst($sat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="harga_beli" class="form-label">Harga Beli <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="harga_beli" name="harga_beli"
                           value="<?= esc($barang['harga_beli'] ?? old('harga_beli')) ?>" min="0" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="harga_jual" class="form-label">Harga Jual <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="harga_jual" name="harga_jual"
                           value="<?= esc($barang['harga_jual'] ?? old('harga_jual')) ?>" min="0" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="stok" name="stok"
                           value="<?= esc($barang['stok'] ?? old('stok', '0')) ?>" min="0" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="stok_minimum" class="form-label">Stok Minimum <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="stok_minimum" name="stok_minimum"
                           value="<?= esc($barang['stok_minimum'] ?? old('stok_minimum', '0')) ?>" min="0" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="foto_barang" class="form-label">Foto Barang</label>
                    <input type="file" class="form-control" id="foto_barang" name="foto_barang" accept="image/*">
                    <?php if (isset($barang) && $barang['foto_barang']): ?>
                        <div class="mt-2">
                            <img src="/<?= esc($barang['foto_barang']) ?>" alt="Foto" width="100" height="100" style="object-fit:cover;" class="rounded">
                        </div>
                    <?php endif; ?>
                    <div id="previewContainer" class="mt-2"></div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Simpan
                </button>
                <a href="/barang" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('foto_barang').addEventListener('change', function(e) {
    const container = document.getElementById('previewContainer');
    container.innerHTML = '';
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(ev) {
            container.innerHTML = '<img src="' + ev.target.result + '" width="100" height="100" style="object-fit:cover;" class="rounded">';
        };
        reader.readAsDataURL(file);
    }
});
</script>
<?= $this->endSection() ?>
