<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card" style="padding:2rem">
    <?php if (session()->get('errors')): ?>
        <div style="border-left:3px solid var(--accent-danger);background:var(--accent-danger-bg);color:var(--accent-danger);padding:0.75rem 1rem;border-radius:var(--radius-sm);margin-bottom:1.5rem;font-size:0.875rem">
            <?= is_array(session()->get('errors')) ? implode('<br>', session()->get('errors')) : esc(session()->get('errors')) ?>
        </div>
    <?php endif; ?>

    <form action="<?= !empty($barang['id']) ? '/barang/' . $barang['id'] : '/barang' ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php if (!empty($barang['id'])): ?>
            <input type="hidden" name="_method" value="PUT">
        <?php endif; ?>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem 2rem">
            <!-- Left Column: Core Info -->
            <div>
                <div class="form-group">
                    <label class="form-label">Kode SKU</label>
                    <input type="text" class="form-input" disabled
                           value="<?= esc($barang['kode_sku'] ?? 'Otomatis (Generate)') ?>">
                </div>

                <div class="form-group">
                    <label for="nama_barang" class="form-label">Nama Barang <span style="color:var(--accent-danger)">*</span></label>
                    <input type="text" class="form-input" id="nama_barang" name="nama_barang"
                           value="<?= esc($barang['nama_barang'] ?? old('nama_barang')) ?>" required>
                </div>

                <div class="form-group">
                    <label for="kategori_id" class="form-label">Kategori <span style="color:var(--accent-danger)">*</span></label>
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

                <div class="form-group">
                    <label for="satuan" class="form-label">Satuan <span style="color:var(--accent-danger)">*</span></label>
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

            <!-- Right Column: Pricing & Stock -->
            <div>
                <div class="form-group">
                    <label for="harga_beli" class="form-label">Harga Beli <span style="color:var(--accent-danger)">*</span></label>
                    <input type="number" class="form-input" id="harga_beli" name="harga_beli"
                           value="<?= esc($barang['harga_beli'] ?? old('harga_beli')) ?>" min="0" required>
                </div>

                <div class="form-group">
                    <label for="harga_jual" class="form-label">Harga Jual <span style="color:var(--accent-danger)">*</span></label>
                    <input type="number" class="form-input" id="harga_jual" name="harga_jual"
                           value="<?= esc($barang['harga_jual'] ?? old('harga_jual')) ?>" min="0" required>
                </div>

                <div class="form-group">
                    <label for="stok" class="form-label">Stok <span style="color:var(--accent-danger)">*</span></label>
                    <input type="number" class="form-input" id="stok" name="stok"
                           value="<?= esc($barang['stok'] ?? old('stok', '0')) ?>" min="0" required>
                </div>

                <div class="form-group">
                    <label for="stok_minimum" class="form-label">Stok Minimum <span style="color:var(--accent-danger)">*</span></label>
                    <input type="number" class="form-input" id="stok_minimum" name="stok_minimum"
                           value="<?= esc($barang['stok_minimum'] ?? old('stok_minimum', '0')) ?>" min="0" required>
                </div>

                <div class="form-group">
                    <label for="foto_barang" class="form-label">Foto Barang</label>
                    <input type="file" class="form-input" id="foto_barang" name="foto_barang" accept="image/*"
                           style="padding:0.5rem 0.75rem">
                    <?php if (isset($barang) && !empty($barang['foto_barang'])): ?>
                        <div style="margin-top:0.75rem">
                            <img src="/<?= esc($barang['foto_barang']) ?>" alt="Foto barang"
                                 style="width:80px;height:80px;object-fit:cover;border-radius:var(--radius-sm);border:1px solid var(--border-light)">
                        </div>
                    <?php endif; ?>
                    <div id="previewContainer" style="margin-top:0.75rem"></div>
                </div>
            </div>
        </div>

        <div style="display:flex;gap:0.75rem;margin-top:1.75rem;padding-top:1.5rem;border-top:1px solid var(--border-light)">
            <button type="submit" class="btn-primary">
                <i class="ph ph-check-circle"></i> Simpan
            </button>
            <a href="/barang" class="btn-ghost">
                <i class="ph ph-x-circle"></i> Batal
            </a>
        </div>
    </form>
</div>

<style>
    @media (max-width: 768px) {
        div[style*="grid-template-columns:1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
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
            const img = document.createElement('img');
            img.src = ev.target.result;
            img.style.cssText = 'width:80px;height:80px;object-fit:cover;border-radius:var(--radius-sm);border:1px solid var(--border-light)';
            container.appendChild(img);
        };
        reader.readAsDataURL(file);
    }
});
</script>
<?= $this->endSection() ?>
