<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?><?= $title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="max-width:640px;margin:0 auto">
    <div class="card" style="padding:2rem">
        <?php if (session()->get('errors')): ?>
            <div style="padding:0.75rem 1rem;border-left:3px solid var(--accent-danger);background:var(--accent-danger-bg);border-radius:var(--radius-sm);margin-bottom:1.5rem;font-size:0.875rem;color:var(--accent-danger)">
                <?= session()->get('errors') ?>
            </div>
        <?php endif; ?>

        <form action="<?= isset($kategori) ? '/kategori/' . $kategori['id'] : '/kategori' ?>" method="POST">
            <?= csrf_field() ?>
            <?php if (isset($kategori)): ?>
                <input type="hidden" name="_method" value="PUT">
            <?php endif; ?>

            <div class="form-group">
                <label for="nama_kategori" class="form-label">Nama Kategori <span style="color:var(--accent-danger)">*</span></label>
                <input type="text" class="form-input" id="nama_kategori" name="nama_kategori"
                       value="<?= esc($kategori['nama_kategori'] ?? old('nama_kategori')) ?>" required>
            </div>

            <div class="form-group">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-textarea" id="deskripsi" name="deskripsi" rows="3"><?= esc($kategori['deskripsi'] ?? old('deskripsi')) ?></textarea>
            </div>

            <div style="display:flex;gap:0.75rem;margin-top:1.75rem">
                <button type="submit" class="btn-primary">
                    <i class="ph ph-check-circle"></i> Simpan
                </button>
                <a href="/kategori" class="btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
