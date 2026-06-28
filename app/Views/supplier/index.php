<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Daftar Supplier<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
    <div></div>
    <a href="/supplier/create" class="btn-primary">
        <i class="ph ph-plus"></i> Tambah Supplier
    </a>
</div>

<div class="card" style="padding:0;overflow:hidden">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:50px">#</th>
                <th>Nama Supplier</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Kontak</th>
                <th style="width:120px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($supplier)): ?>
                <tr>
                    <td colspan="6" style="text-align:center;padding:2rem;color:var(--text-tertiary)">
                        Belum ada data supplier.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($supplier as $i => $item): ?>
                <tr>
                    <td style="color:var(--text-tertiary)"><?= $i + 1 ?></td>
                    <td style="font-weight:500"><?= esc($item['nama_supplier']) ?></td>
                    <td style="color:var(--text-secondary)"><?= esc($item['alamat'] ?? '-') ?></td>
                    <td style="color:var(--text-secondary)"><?= esc($item['no_telepon'] ?? '-') ?></td>
                    <td style="color:var(--text-secondary)"><?= esc($item['nama_kontak'] ?? '-') ?></td>
                    <td>
                        <div style="display:flex;gap:0.375rem">
                            <a href="/supplier/<?= $item['id'] ?>/edit" class="btn-icon">
                                <i class="ph ph-pencil"></i>
                            </a>
                            <form action="/supplier/<?= $item['id'] ?>" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn-icon danger">
                                    <i class="ph ph-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
