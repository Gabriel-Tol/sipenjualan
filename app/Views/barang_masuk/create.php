<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Tambah Penerimaan Barang<?= $this->endSection() ?>

<?= $this->section('content') ?>

<a href="/barang-masuk" style="display:inline-flex;align-items:center;gap:0.5rem;font-size:0.875rem;color:var(--text-secondary);text-decoration:none;margin-bottom:1.5rem;transition:color 150ms ease" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-secondary)'">
    <i class="ph ph-arrow-left"></i> Kembali ke Daftar Barang Masuk
</a>

<form action="/barang-masuk" method="POST" id="formBarangMasuk">
    <?= csrf_field() ?>

    <div class="card" style="margin-bottom:1.5rem">
        <h2 style="font-family:var(--font-serif);font-size:1.125rem;font-weight:600;color:var(--text-primary);margin-bottom:1.25rem">Informasi Penerimaan</h2>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
            <div class="form-group">
                <label class="form-label" for="supplier_id">Supplier</label>
                <select name="supplier_id" id="supplier_id" class="form-select" required>
                    <option value="">-- Pilih Supplier --</option>
                    <?php foreach ($suppliers as $supplier): ?>
                        <option value="<?= $supplier['id'] ?>" <?= old('supplier_id') == $supplier['id'] ? 'selected' : '' ?>>
                            <?= esc($supplier['nama_supplier']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="tanggal_masuk">Tanggal Penerimaan</label>
                <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="form-input"
                       value="<?= old('tanggal_masuk', date('Y-m-d')) ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="keterangan">Keterangan (Opsional)</label>
            <textarea name="keterangan" id="keterangan" class="form-input" rows="2" style="resize:vertical;min-height:60px"><?= old('keterangan') ?></textarea>
        </div>
    </div>

    <div class="card" style="margin-bottom:1.5rem">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem">
            <h2 style="font-family:var(--font-serif);font-size:1.125rem;font-weight:600;color:var(--text-primary);margin:0">Detail Items</h2>
            <button type="button" id="btnAddItem" class="btn-ghost" style="font-size:0.8125rem">
                <i class="ph ph-plus"></i> Tambah Item
            </button>
        </div>

        <div style="overflow-x:auto">
            <table class="data-table" id="itemsTable">
                <thead>
                    <tr>
                        <th style="width:35%">Barang</th>
                        <th style="width:15%;text-align:right">Harga Beli</th>
                        <th style="width:15%;text-align:right">Jumlah</th>
                        <th style="width:20%;text-align:right">Subtotal</th>
                        <th style="width:15%;text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="itemsBody">
                    <tr id="row-empty">
                        <td colspan="5" style="text-align:center;padding:2rem 1rem;color:var(--text-tertiary)">
                            Belum ada item. Klik "Tambah Item" untuk menambahkan barang.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="display:flex;justify-content:flex-end;margin-top:1.25rem;padding-top:1rem;border-top:1px solid var(--border-light)">
            <div style="text-align:right">
                <span style="font-size:0.8125rem;color:var(--text-secondary);display:block;margin-bottom:0.25rem">Total Nilai</span>
                <span id="totalNilai" style="font-size:1.25rem;font-weight:600;color:var(--text-primary);font-variant-numeric:tabular-nums">Rp 0</span>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:0.75rem;justify-content:flex-end">
        <a href="/barang-masuk" class="btn-ghost">Batal</a>
        <button type="submit" class="btn-primary" id="btnSubmit">
            <i class="ph ph-floppy-disk"></i> Simpan Penerimaan
        </button>
    </div>
</form>

<script>
(function() {
    const barangData = <?= json_encode($barang) ?>;
    let rowIndex = 0;

    const tbody = document.getElementById('itemsBody');
    const btnAdd = document.getElementById('btnAddItem');
    const totalEl = document.getElementById('totalNilai');
    const form = document.getElementById('formBarangMasuk');

    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function createBarangOptions() {
        let html = '<option value="">-- Pilih Barang --</option>';
        barangData.forEach(b => {
            html += `<option value="${b.id}" data-harga="${b.harga_beli}" data-stok="${b.stok}">${escHtml(b.nama_barang)} (Stok: ${b.stok})</option>`;
        });
        return html;
    }

    function escHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function addRow() {
        const emptyRow = document.getElementById('row-empty');
        if (emptyRow) emptyRow.remove();

        const tr = document.createElement('tr');
        tr.id = `row-${rowIndex}`;
        tr.innerHTML = `
            <td>
                <select name="barang_id[]" class="form-select barang-select" data-row="${rowIndex}" required style="font-size:0.8125rem">
                    ${createBarangOptions()}
                </select>
            </td>
            <td>
                <input type="text" class="form-input harga-display" data-row="${rowIndex}" value="0" readonly style="text-align:right;font-size:0.8125rem;font-variant-numeric:tabular-nums">
                <input type="hidden" name="harga_beli[]" class="harga-input" data-row="${rowIndex}" value="0">
            </td>
            <td>
                <input type="number" name="jumlah[]" class="form-input jumlah-input" data-row="${rowIndex}" min="1" value="1" required style="text-align:right;font-size:0.8125rem">
            </td>
            <td>
                <input type="text" class="form-input subtotal-display" data-row="${rowIndex}" value="0" readonly style="text-align:right;font-size:0.8125rem;font-weight:500;font-variant-numeric:tabular-nums">
                <input type="hidden" name="subtotal[]" class="subtotal-input" data-row="${rowIndex}" value="0">
            </td>
            <td style="text-align:center">
                <button type="button" class="btn-icon danger btn-remove" data-row="${rowIndex}" title="Hapus">
                    <i class="ph ph-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);

        tr.querySelector('.barang-select').addEventListener('change', handleBarangChange);
        tr.querySelector('.jumlah-input').addEventListener('input', handleJumlahChange);
        tr.querySelector('.btn-remove').addEventListener('click', handleRemove);

        rowIndex++;
    }

    function handleBarangChange(e) {
        const row = e.target.closest('tr');
        const option = e.target.options[e.target.selectedIndex];
        const harga = option.dataset.harga || 0;

        row.querySelector('.harga-display').value = formatRupiah(parseInt(harga));
        row.querySelector('.harga-input').value = harga;

        recalcRow(row);
        recalcTotal();
    }

    function handleJumlahChange(e) {
        const row = e.target.closest('tr');
        recalcRow(row);
        recalcTotal();
    }

    function recalcRow(row) {
        const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
        const jumlah = parseInt(row.querySelector('.jumlah-input').value) || 0;
        const subtotal = harga * jumlah;

        row.querySelector('.subtotal-display').value = formatRupiah(subtotal);
        row.querySelector('.subtotal-input').value = subtotal;
    }

    function recalcTotal() {
        let total = 0;
        document.querySelectorAll('.subtotal-input').forEach(el => {
            total += parseFloat(el.value) || 0;
        });
        totalEl.textContent = formatRupiah(total);
    }

    function handleRemove(e) {
        const btn = e.currentTarget;
        const row = btn.closest('tr');
        row.remove();

        if (tbody.children.length === 0) {
            tbody.innerHTML = `
                <tr id="row-empty">
                    <td colspan="5" style="text-align:center;padding:2rem 1rem;color:var(--text-tertiary)">
                        Belum ada item. Klik "Tambah Item" untuk menambahkan barang.
                    </td>
                </tr>
            `;
        }
        recalcTotal();
    }

    btnAdd.addEventListener('click', addRow);

    form.addEventListener('submit', function(e) {
        const selects = document.querySelectorAll('.barang-select');
        if (selects.length === 0) {
            e.preventDefault();
            alert('Minimal satu item harus ditambahkan.');
            return;
        }

        let valid = true;
        selects.forEach(sel => {
            if (!sel.value) {
                valid = false;
            }
        });
        if (!valid) {
            e.preventDefault();
            alert('Semua item harus memilih barang.');
            return;
        }
    });

    addRow();
})();
</script>

<?= $this->endSection() ?>
