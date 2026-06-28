<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Detail Barang<?= $this->endSection() ?>

<?= $this->section('content') ?>

<style>
  @media (max-width: 768px) {
    .show-grid { grid-template-columns: 1fr !important; }
  }
</style>

<a href="/barang" class="inline-flex items-center gap-1.5 text-sm font-medium transition-colors" style="color: var(--text-secondary); text-decoration: none; margin-bottom: 1.5rem;" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-secondary)'">
  <ph-arrow-left weight="bold" style="font-size: 1rem;"></ph-arrow-left>
  Kembali ke Daftar Barang
</a>

<div class="show-grid" style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem; align-items: start;">
  {{-- Left: Image --}}
  <div style="background: var(--bg-card); border-radius: var(--radius-lg); box-shadow: var(--shadow-xs); overflow: hidden;">
    <div style="padding: 1.5rem; display: flex; align-items: center; justify-content: center; min-height: 240px;">
      <?php if ($barang['foto_barang']): ?>
        <img src="/<?= esc($barang['foto_barang']) ?>" alt="<?= esc($barang['nama_barang']) ?>" style="width: 100%; max-height: 300px; object-fit: cover; border-radius: var(--radius-sm);">
      <?php else: ?>
        <div style="width: 100%; height: 200px; background: var(--bg-primary); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center;">
          <ph-image weight="light" style="font-size: 3rem; color: var(--text-tertiary);"></ph-image>
        </div>
      <?php endif; ?>
    </div>
  </div>

  {{-- Right: Detail --}}
  <div style="background: var(--bg-card); border-radius: var(--radius-lg); box-shadow: var(--shadow-xs);">
    <div style="padding: 2rem;">
      <h1 style="font-family: var(--font-serif); font-size: 1.5rem; font-weight: 700; color: var(--text-primary); margin: 0 0 0.25rem 0;">
        <?= esc($barang['nama_barang']) ?>
      </h1>
      <p style="font-family: 'SF Mono', 'Fira Code', monospace; font-size: 0.8125rem; color: var(--text-tertiary); margin: 0 0 1.5rem 0;">
        <?= esc($barang['kode_sku']) ?>
      </p>

      <?php
        $fields = [
          ['label' => 'Kategori',     'value' => $kategori['nama_kategori'] ?? '-'],
          ['label' => 'Harga Beli',   'value' => 'Rp ' . number_format($barang['harga_beli'], 0, ',', '.')],
          ['label' => 'Harga Jual',   'value' => 'Rp ' . number_format($barang['harga_jual'], 0, ',', '.')],
          ['label' => 'Stok',         'value' => $barang['stok'], 'type' => 'stok'],
          ['label' => 'Stok Minimum', 'value' => $barang['stok_minimum']],
          ['label' => 'Satuan',       'value' => esc($barang['satuan'])],
        ];
      ?>

      <div>
        <?php foreach ($fields as $i => $field): ?>
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; <?= $i < count($fields) - 1 ? 'border-bottom: 1px solid var(--border-light);' : '' ?>">
            <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); font-weight: 500;">
              <?= $field['label'] ?>
            </span>
            <span style="font-size: 0.875rem; color: var(--text-primary); font-weight: 500; text-align: right;">
              <?php if (isset($field['type']) && $field['type'] === 'stok'): ?>
                <?php $stok = $barang['stok']; $min = $barang['stok_minimum']; ?>
                <?php if ($stok == 0): ?>
                  <span style="display: inline-flex; align-items: center; gap: 0.375rem;">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--accent-danger);"></span>
                    Habis
                  </span>
                <?php elseif ($stok <= $min): ?>
                  <span style="display: inline-flex; align-items: center; gap: 0.375rem;">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--accent-warning);"></span>
                    <?= $stok ?> &middot; Kritis
                  </span>
                <?php else: ?>
                  <span style="display: inline-flex; align-items: center; gap: 0.375rem;">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--accent-success);"></span>
                    <?= $stok ?> &middot; Aman
                  </span>
                <?php endif; ?>
              <?php else: ?>
                <?= $field['value'] ?>
              <?php endif; ?>
            </span>
          </div>
        <?php endforeach; ?>
      </div>

      <div style="display: flex; gap: 0.75rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-light);">
        <a href="/barang/<?= $barang['id'] ?>/edit" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1.25rem; background: var(--text-primary); color: var(--bg-card); font-size: 0.875rem; font-weight: 500; border-radius: var(--radius-sm); text-decoration: none; transition: opacity 0.15s;" onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
          <ph-pencil weight="bold" style="font-size: 1rem;"></ph-pencil>
          Edit
        </a>
        <a href="/barang" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1.25rem; background: transparent; color: var(--text-secondary); font-size: 0.875rem; font-weight: 500; border-radius: var(--radius-sm); text-decoration: none; transition: color 0.15s;" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-secondary)'">
          Kembali
        </a>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
