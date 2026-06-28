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

        <form action="<?= isset($supplier) ? '/supplier/' . $supplier['id'] : '/supplier' ?>" method="POST">
            <?= csrf_field() ?>
            <?php if (isset($supplier)): ?>
                <input type="hidden" name="_method" value="PUT">
            <?php endif; ?>

            <div class="form-group">
                <label for="nama_supplier" class="form-label">Nama Supplier <span style="color:var(--accent-danger)">*</span></label>
                <input type="text" class="form-input" id="nama_supplier" name="nama_supplier"
                       value="<?= esc($supplier['nama_supplier'] ?? old('nama_supplier')) ?>" required>
            </div>

            <div class="form-group">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-textarea" id="alamat" name="alamat" rows="3"><?= esc($supplier['alamat'] ?? old('alamat')) ?></textarea>
            </div>

            <div class="form-group">
                <label for="no_telepon" class="form-label">No. Telepon</label>
                <input type="text" class="form-input" id="no_telepon" name="no_telepon"
                       value="<?= esc($supplier['no_telepon'] ?? old('no_telepon')) ?>">
            </div>

            <div class="form-group">
                <label for="nama_kontak" class="form-label">Nama Kontak</label>
                <input type="text" class="form-input" id="nama_kontak" name="nama_kontak"
                       value="<?= esc($supplier['nama_kontak'] ?? old('nama_kontak')) ?>">
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-input" id="email" name="email"
                       value="<?= esc($supplier['email'] ?? old('email')) ?>">
            </div>

            <div style="display:flex;gap:0.75rem;margin-top:1.75rem">
                <button type="submit" class="btn-primary">
                    <i class="ph ph-check-circle"></i> Simpan
                </button>
                <a href="/supplier" class="btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
