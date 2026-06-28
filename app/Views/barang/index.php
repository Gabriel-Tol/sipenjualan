<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Daftar Barang<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
    <h1 style="font-family:var(--font-serif);font-size:1.75rem;font-weight:600;color:var(--text-primary)">Daftar Barang</h1>
    <a href="/barang/create" class="btn-primary">
        <i class="ph ph-plus"></i> Tambah Barang
    </a>
</div>

<form method="get" action="/barang" style="margin-bottom:1.5rem">
    <div style="position:relative;max-width:360px">
        <i class="ph ph-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-tertiary);font-size:1rem;pointer-events:none"></i>
        <input type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Cari barang..."
               class="form-input" style="padding-left:2.25rem">
    </div>
</form>

<div class="card" style="padding:0;overflow:hidden">
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:48px;text-align:center">#</th>
                <th>SKU</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th style="text-align:right">Harga Jual</th>
                <th style="text-align:center">Stok</th>
                <th style="width:100px;text-align:center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($barang)): ?>
                <tr>
                    <td colspan="7" style="text-align:center;padding:3rem 1rem;color:var(--text-tertiary)">
                        Belum ada data barang.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($barang as $i => $item): ?>
                <tr>
                    <td style="text-align:center;color:var(--text-tertiary)"><?= $i + 1 ?></td>
                    <td>
                        <code style="font-family:monospace;font-size:0.8125rem;background:var(--bg-subtle);padding:0.125rem 0.375rem;border-radius:var(--radius-sm)"><?= esc($item['kode_sku']) ?></code>
                    </td>
                    <td><?= esc($item['nama_barang']) ?></td>
                    <td style="color:var(--text-secondary)"><?= esc($item['nama_kategori'] ?? '-') ?></td>
                    <td style="text-align:right;font-variant-numeric:tabular-nums">Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?></td>
                    <td style="text-align:center">
                        <?php if ($item['stok'] == 0): ?>
                            <span class="badge badge-danger"><span class="badge-dot"></span> Habis</span>
                        <?php elseif ($item['stok'] <= $item['stok_minimum']): ?>
                            <span class="badge badge-warning"><span class="badge-dot"></span> Kritis (<?= $item['stok'] ?>)</span>
                        <?php else: ?>
                            <span class="badge badge-success"><span class="badge-dot"></span> Aman (<?= $item['stok'] ?>)</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center">
                        <div style="display:flex;gap:0.375rem;justify-content:center">
                            <a href="/barang/<?= $item['id'] ?>/edit" class="btn-icon" title="Edit">
                                <i class="ph ph-pencil"></i>
                            </a>
                            <form action="/barang/<?= $item['id'] ?>" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn-icon danger" title="Hapus">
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
