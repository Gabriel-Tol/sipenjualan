<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Daftar Kategori<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
    <div></div>
    <a href="/kategori/create" class="btn-primary">
        <i class="ph ph-plus"></i> Tambah Kategori
    </a>
</div>

<div class="card" style="padding:0;overflow:hidden">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:50px">#</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th style="width:120px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($kategori)): ?>
                <tr>
                    <td colspan="4" style="text-align:center;padding:2rem;color:var(--text-tertiary)">
                        Belum ada data kategori.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($kategori as $i => $item): ?>
                <tr>
                    <td style="color:var(--text-tertiary)"><?= $i + 1 ?></td>
                    <td style="font-weight:500"><?= esc($item['nama_kategori']) ?></td>
                    <td style="color:var(--text-secondary)"><?= esc($item['deskripsi'] ?? '-') ?></td>
                    <td>
                        <div style="display:flex;gap:0.375rem">
                            <a href="/kategori/<?= $item['id'] ?>/edit" class="btn-icon">
                                <i class="ph ph-pencil"></i>
                            </a>
                            <form action="/kategori/<?= $item['id'] ?>" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
