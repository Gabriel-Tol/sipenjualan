<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Kasir / POS<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
    <div>
        <h1 style="font-family:var(--font-serif);font-size:1.75rem;font-weight:600;color:var(--text-primary);letter-spacing:-0.02em;margin:0 0 0.125rem 0">Kasir / POS</h1>
        <p style="font-size:0.8125rem;color:var(--text-tertiary);margin:0">Pilih barang dan proses penjualan</p>
    </div>
    <div style="display:flex;gap:0.75rem;align-items:center">
        <span id="trxCount" style="font-size:0.8125rem;color:var(--text-tertiary);padding:0.375rem 0.75rem;background:var(--bg-subtle);border-radius:var(--radius-sm)">0 transaksi hari ini</span>
        <a href="/transaksi" class="btn-ghost">
            <i class="ph ph-clock-counter-clockwise"></i> Riwayat
        </a>
    </div>
</div>

<div id="posLayout" style="display:grid;grid-template-columns:1fr 400px;gap:1.5rem;height:calc(100dvh - 180px)">
    <!-- Left: Search & Items -->
    <div style="display:flex;flex-direction:column;min-height:0">
        <div style="position:relative;margin-bottom:1rem">
            <i class="ph ph-magnifying-glass" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-tertiary);font-size:1.125rem;pointer-events:none"></i>
            <input type="text" id="searchInput" placeholder="Cari barang berdasarkan nama atau SKU..."
                   style="width:100%;padding:0.75rem 1rem 0.75rem 2.75rem;border:1px solid var(--border-light);border-radius:var(--radius-md);font-size:0.9375rem;color:var(--text-primary);background:var(--bg-card);transition:all 200ms ease;box-shadow:var(--shadow-xs)"
                   onfocus="this.style.borderColor='var(--text-primary)';this.style.boxShadow='0 0 0 3px rgba(17,17,17,0.06)'"
                   onblur="this.style.borderColor='var(--border-light)';this.style.boxShadow='var(--shadow-xs)'">
        </div>
        <div id="barangGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:0.75rem;overflow-y:auto;padding-right:0.5rem;flex:1;align-content:start">
            <!-- Items rendered by JS -->
        </div>
    </div>

    <!-- Right: Cart -->
    <div style="display:flex;flex-direction:column;background:var(--bg-card);border-radius:var(--radius-lg);box-shadow:var(--shadow-xs);overflow:hidden;border:1px solid var(--border-light)">
        <!-- Cart Header -->
        <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--border-light);display:flex;justify-content:space-between;align-items:center;background:var(--bg-subtle)">
            <h3 style="font-size:0.875rem;font-weight:600;color:var(--text-primary);margin:0;display:flex;align-items:center;gap:0.5rem">
                <i class="ph ph-shopping-cart" style="font-size:1rem;color:var(--text-secondary)"></i> Keranjang
            </h3>
            <span id="cartCount" style="font-size:0.75rem;font-weight:500;color:var(--text-tertiary);background:var(--bg-card);padding:0.25rem 0.625rem;border-radius:99px;border:1px solid var(--border-light)">0 item</span>
        </div>

        <!-- Cart Items -->
        <div id="cartItems" style="flex:1;overflow-y:auto;padding:0.75rem 1.25rem;min-height:120px">
        </div>
        <div id="emptyCart" style="text-align:center;padding:2.5rem 1rem;color:var(--text-tertiary);display:block">
            <div style="width:48px;height:48px;border-radius:50%;background:var(--bg-subtle);display:flex;align-items:center;justify-content:center;margin:0 auto 0.75rem">
                <i class="ph ph-shopping-cart" style="font-size:1.25rem;color:var(--text-tertiary)"></i>
            </div>
            <p style="font-size:0.8125rem;font-weight:500;color:var(--text-secondary);margin:0 0 0.25rem 0">Keranjang kosong</p>
            <p style="font-size:0.75rem;color:var(--text-tertiary);margin:0">Klik "Tambah" pada barang untuk memulai</p>
        </div>

        <!-- Payment Summary -->
        <div style="border-top:1px solid var(--border-light);padding:1rem 1.25rem;background:var(--bg-card)">
            <div style="display:flex;justify-content:space-between;margin-bottom:0.375rem">
                <span style="font-size:0.8125rem;color:var(--text-secondary)">Subtotal</span>
                <span id="subtotalDisplay" style="font-size:0.8125rem;font-variant-numeric:tabular-nums;color:var(--text-secondary)">Rp 0</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem">
                <span style="font-size:0.8125rem;color:var(--text-secondary)">Diskon (Rp)</span>
                <input type="number" id="diskonInput" value="0" min="0"
                       style="width:110px;text-align:right;padding:0.375rem 0.5rem;border:1px solid var(--border-light);border-radius:var(--radius-sm);font-size:0.8125rem;color:var(--text-primary);background:var(--bg-card);font-variant-numeric:tabular-nums;transition:border-color 150ms ease"
                       onfocus="this.style.borderColor='var(--text-primary)'"
                       onblur="this.style.borderColor='var(--border-light)'"
                       oninput="recalculate()">
            </div>
            <div style="background:var(--bg-subtle);border-radius:var(--radius-sm);padding:0.625rem 0.75rem;margin-bottom:0.75rem">
                <div style="display:flex;justify-content:space-between;align-items:baseline">
                    <span style="font-size:0.8125rem;font-weight:500;color:var(--text-secondary)">Total</span>
                    <span id="totalDisplay" style="font-size:1.25rem;font-weight:600;color:var(--text-primary);font-variant-numeric:tabular-nums;letter-spacing:-0.02em">Rp 0</span>
                </div>
            </div>

            <div style="margin-bottom:0.75rem">
                <label style="font-size:0.75rem;font-weight:500;color:var(--text-secondary);display:block;margin-bottom:0.375rem;text-transform:uppercase;letter-spacing:0.04em">Uang Diterima</label>
                <input type="number" id="uangInput" value="0" min="0" placeholder="0"
                       style="width:100%;padding:0.625rem 0.75rem;border:1px solid var(--border-light);border-radius:var(--radius-sm);font-size:0.9375rem;color:var(--text-primary);background:var(--bg-card);font-variant-numeric:tabular-nums;transition:all 150ms ease;box-shadow:var(--shadow-xs)"
                       onfocus="this.style.borderColor='var(--text-primary)';this.style.boxShadow='0 0 0 3px rgba(17,17,17,0.06)'"
                       onblur="this.style.borderColor='var(--border-light)';this.style.boxShadow='var(--shadow-xs)'"
                       oninput="recalculate()">
            </div>

            <div style="margin-bottom:1rem;padding:0.625rem 0.75rem;border-radius:var(--radius-sm);background:var(--bg-subtle);border:1px solid var(--border-light)">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <span style="font-size:0.75rem;font-weight:500;color:var(--text-secondary);text-transform:uppercase;letter-spacing:0.04em">Kembalian</span>
                    <span id="kembalianDisplay" style="font-size:0.9375rem;font-weight:600;color:var(--text-primary);font-variant-numeric:tabular-nums">Rp 0</span>
                </div>
            </div>

            <button id="btnBayar" onclick="submitTransaction()" class="btn-primary" style="width:100%;justify-content:center;padding:0.75rem;font-size:0.875rem;font-weight:600;margin-bottom:0.5rem;transition:all 200ms ease">
                <i class="ph ph-money"></i> Bayar & Simpan
            </button>
            <button onclick="resetCart()" class="btn-ghost" style="width:100%;justify-content:center;font-size:0.8125rem">
                <i class="ph ph-arrow-clockwise"></i> Transaksi Baru
            </button>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" style="display:none;position:fixed;inset:0;z-index:200;background:rgba(0,0,0,0.4);backdrop-filter:blur(4px);justify-content:center;align-items:center">
    <div style="background:var(--bg-card);border-radius:var(--radius-lg);box-shadow:0 20px 60px rgba(0,0,0,0.15);max-width:400px;width:90%;text-align:center;padding:2.5rem 2rem">
        <div style="width:64px;height:64px;border-radius:50%;background:var(--accent-success-bg);display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem">
            <i class="ph ph-check-circle" style="font-size:2rem;color:var(--accent-success)"></i>
        </div>
        <h3 style="font-family:var(--font-serif);font-size:1.25rem;font-weight:600;color:var(--text-primary);margin:0 0 0.375rem 0">Transaksi Berhasil</h3>
        <p id="successNoTrx" style="font-size:0.875rem;color:var(--text-secondary);margin:0 0 1.75rem 0"></p>
        <div style="display:flex;gap:0.75rem;justify-content:center">
            <button onclick="cetakNota()" class="btn-primary" style="padding:0.625rem 1.25rem;font-size:0.875rem">
                <i class="ph ph-receipt"></i> Cetak Nota
            </button>
            <button onclick="newTransaction()" class="btn-ghost" style="padding:0.625rem 1.25rem;font-size:0.875rem">
                <i class="ph ph-arrow-clockwise"></i> Transaksi Baru
            </button>
        </div>
    </div>
</div>

<style>
    .barang-card {
        background: var(--bg-card);
        border: 1px solid var(--border-light);
        border-radius: var(--radius-md);
        padding: 0.875rem;
        transition: all 200ms ease;
        position: relative;
        align-self: start;
    }
    .barang-card:hover {
        border-color: var(--border-medium);
        box-shadow: var(--shadow-sm);
        transform: translateY(-1px);
    }
    .barang-card:active {
        transform: translateY(0);
        box-shadow: var(--shadow-xs);
    }
    .barang-card .nama {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.375rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.3;
    }
    .barang-card .info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.625rem;
    }
    .barang-card .stok {
        font-size: 0.6875rem;
        color: var(--text-tertiary);
        font-variant-numeric: tabular-nums;
    }
    .barang-card .harga {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--text-primary);
        font-variant-numeric: tabular-nums;
    }
    .barang-card .btn-tambah {
        width: 100%;
        padding: 0.5rem;
        font-size: 0.75rem;
        font-weight: 500;
        border: 1px solid var(--border-light);
        border-radius: var(--radius-sm);
        background: var(--bg-subtle);
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 150ms ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.375rem;
    }
    .barang-card .btn-tambah:hover {
        background: var(--text-primary);
        color: var(--text-inverse);
        border-color: var(--text-primary);
        transform: scale(1.02);
    }
    .barang-card .btn-tambah:active {
        transform: scale(0.98);
    }
    .cart-item {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--border-light);
        transition: background 150ms ease;
    }
    .cart-item:last-child { border-bottom: none; }
    .cart-item:hover { background: var(--bg-subtle); margin: 0 -0.625rem; padding-left: 0.625rem; padding-right: 0.625rem; border-radius: var(--radius-sm); }
    .cart-item .item-info { flex: 1; min-width: 0; }
    .cart-item .item-name {
        font-size: 0.8125rem;
        font-weight: 500;
        color: var(--text-primary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .cart-item .item-price {
        font-size: 0.6875rem;
        color: var(--text-tertiary);
        font-variant-numeric: tabular-nums;
        margin-top: 0.125rem;
    }
    .cart-item .item-subtotal {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--text-primary);
        font-variant-numeric: tabular-nums;
        text-align: right;
        min-width: 85px;
    }
    .cart-item .qty-control {
        display: flex;
        align-items: center;
        gap: 0;
        border: 1px solid var(--border-light);
        border-radius: var(--radius-sm);
        overflow: hidden;
    }
    .cart-item .qty-btn {
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--bg-subtle);
        border: none;
        cursor: pointer;
        font-size: 0.875rem;
        color: var(--text-secondary);
        transition: all 150ms ease;
    }
    .cart-item .qty-btn:hover {
        background: var(--text-primary);
        color: var(--text-inverse);
    }
    .cart-item .qty-btn:active {
        transform: scale(0.92);
    }
    .cart-item .qty-value {
        width: 32px;
        height: 28px;
        text-align: center;
        border: none;
        border-left: 1px solid var(--border-light);
        border-right: 1px solid var(--border-light);
        font-size: 0.8125rem;
        font-variant-numeric: tabular-nums;
        font-weight: 500;
        color: var(--text-primary);
        background: var(--bg-card);
    }
    .cart-item .btn-remove {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text-tertiary);
        font-size: 0.875rem;
        border-radius: var(--radius-sm);
        transition: all 150ms ease;
    }
    .cart-item .btn-remove:hover {
        color: var(--accent-danger);
        background: var(--accent-danger-bg);
    }
    #kembalianDisplay.negative {
        color: var(--accent-danger) !important;
    }
    @media (max-width: 900px) {
        #posLayout { grid-template-columns: 1fr !important; height: auto !important; }
    }
</style>

<script>
const BARANG_DATA = <?= json_encode($barang) ?>;
let cart = [];
let lastTrxId = null;

function formatRp(n) {
    return 'Rp ' + Number(n).toLocaleString('id-ID');
}

function renderBarangGrid(keyword = '') {
    const grid = document.getElementById('barangGrid');
    const kw = keyword.toLowerCase();
    const filtered = BARANG_DATA.filter(b =>
        b.nama_barang.toLowerCase().includes(kw) ||
        b.kode_sku.toLowerCase().includes(kw)
    );

    if (filtered.length === 0) {
        grid.innerHTML = `
            <div style="grid-column:1/-1;text-align:center;padding:3rem 1rem">
                <div style="width:48px;height:48px;border-radius:50%;background:var(--bg-subtle);display:flex;align-items:center;justify-content:center;margin:0 auto 0.75rem">
                    <i class="ph ph-magnifying-glass" style="font-size:1.25rem;color:var(--text-tertiary)"></i>
                </div>
                <p style="font-size:0.875rem;font-weight:500;color:var(--text-secondary);margin:0 0 0.25rem 0">Barang tidak ditemukan</p>
                <p style="font-size:0.75rem;color:var(--text-tertiary);margin:0">Coba kata kunci pencarian lain</p>
            </div>`;
        return;
    }

    grid.innerHTML = filtered.map(b => `
        <div class="barang-card">
            <div class="nama" title="${escapeHtml(b.nama_barang)}">${escapeHtml(b.nama_barang)}</div>
            <div class="info">
                <span class="stok">Stok: ${b.stok}</span>
                <span class="harga">${formatRp(b.harga_jual)}</span>
            </div>
            <button class="btn-tambah" onclick="addToCart(${b.id})">
                <i class="ph ph-plus"></i> Tambah
            </button>
        </div>
    `).join('');
}

function addToCart(barangId) {
    barangId = Number(barangId);
    const barang = BARANG_DATA.find(b => Number(b.id) === barangId);
    if (!barang) return;

    const existing = cart.find(c => c.id === barangId);
    if (existing) {
        if (existing.qty < barang.stok) {
            existing.qty++;
        }
    } else {
        cart.push({
            id: barangId,
            nama: barang.nama_barang,
            harga_jual: Number(barang.harga_jual),
            stok: barang.stok,
            qty: 1
        });
    }
    renderCart();
}

function updateQty(barangId, delta) {
    barangId = Number(barangId);
    const item = cart.find(c => c.id === barangId);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) {
        cart = cart.filter(c => c.id !== barangId);
    } else if (item.qty > item.stok) {
        item.qty = item.stok;
    }
    renderCart();
}

function setQty(barangId, val) {
    barangId = Number(barangId);
    const item = cart.find(c => c.id === barangId);
    if (!item) return;
    const qty = parseInt(val) || 0;
    if (qty <= 0) {
        cart = cart.filter(c => c.id !== barangId);
    } else {
        item.qty = Math.min(qty, item.stok);
    }
    renderCart();
}

function removeItem(barangId) {
    barangId = Number(barangId);
    cart = cart.filter(c => c.id !== barangId);
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cartItems');
    const emptyEl = document.getElementById('emptyCart');
    const countEl = document.getElementById('cartCount');

    if (cart.length === 0) {
        container.innerHTML = '';
        emptyEl.style.display = 'block';
        countEl.textContent = '0 item';
        recalculate();
        return;
    }

    emptyEl.style.display = 'none';
    const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
    countEl.textContent = totalQty + ' item';

    container.innerHTML = cart.map(item => {
        const sub = item.harga_jual * item.qty;
        return `
            <div class="cart-item">
                <div class="item-info">
                    <div class="item-name" title="${escapeHtml(item.nama)}">${escapeHtml(item.nama)}</div>
                    <div class="item-price">${formatRp(item.harga_jual)}</div>
                </div>
                <div class="qty-control">
                    <button class="qty-btn" onclick="updateQty(${item.id}, -1)" title="Kurangi">−</button>
                    <input type="number" class="qty-value" value="${item.qty}" min="1" max="${item.stok}"
                           onchange="setQty(${item.id}, this.value)" onblur="setQty(${item.id}, this.value)">
                    <button class="qty-btn" onclick="updateQty(${item.id}, 1)" title="Tambah">+</button>
                </div>
                <div class="item-subtotal">${formatRp(sub)}</div>
                <button class="btn-remove" onclick="removeItem(${item.id})" title="Hapus item">
                    <i class="ph ph-x"></i>
                </button>
            </div>
        `;
    }).join('');

    recalculate();
}

function recalculate() {
    const subtotal = cart.reduce((sum, item) => sum + (item.harga_jual * item.qty), 0);
    const diskon = Math.max(0, parseFloat(document.getElementById('diskonInput').value) || 0);
    const total = Math.max(0, subtotal - diskon);
    const uang = parseFloat(document.getElementById('uangInput').value) || 0;
    const kembalian = uang - total;

    document.getElementById('subtotalDisplay').textContent = formatRp(subtotal);
    document.getElementById('totalDisplay').textContent = formatRp(total);

    const kembEl = document.getElementById('kembalianDisplay');
    kembEl.textContent = formatRp(kembalian);
    if (kembalian < 0) {
        kembEl.classList.add('negative');
    } else {
        kembEl.classList.remove('negative');
    }

    const btnBayar = document.getElementById('btnBayar');
    if (cart.length === 0 || uang <= 0 || uang < total) {
        btnBayar.style.opacity = '0.5';
        btnBayar.style.cursor = 'not-allowed';
    } else {
        btnBayar.style.opacity = '1';
        btnBayar.style.cursor = 'pointer';
    }
}

async function submitTransaction() {
    if (cart.length === 0) {
        alert('Keranjang kosong. Tambahkan barang terlebih dahulu.');
        return;
    }

    const diskon = Math.max(0, parseFloat(document.getElementById('diskonInput').value) || 0);
    const subtotal = cart.reduce((sum, item) => sum + (item.harga_jual * item.qty), 0);
    const total = Math.max(0, subtotal - diskon);
    const uang = parseFloat(document.getElementById('uangInput').value) || 0;

    if (uang <= 0) {
        alert('Masukkan uang diterima terlebih dahulu.');
        document.getElementById('uangInput').focus();
        return;
    }

    if (uang < total) {
        alert('Uang diterima kurang dari total bayar. Kekurangan: ' + formatRp(total - uang));
        document.getElementById('uangInput').focus();
        return;
    }

    const btn = document.getElementById('btnBayar');
    btn.disabled = true;
    btn.innerHTML = '<i class="ph ph-spinner"></i> Memproses...';

    const payload = {
        items: cart.map(c => ({ barang_id: c.id, jumlah: c.qty })),
        diskon: diskon,
        uang_diterima: uang,
        catatan: ''
    };

    try {
        const resp = await fetch('/transaksi/store', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(payload)
        });

        const data = await resp.json();

        if (data.success) {
            lastTrxId = data.transaksi_id;
            document.getElementById('successNoTrx').textContent = 'No. ' + data.no_transaksi;
            document.getElementById('successModal').style.display = 'flex';

            cart.forEach(c => {
                const b = BARANG_DATA.find(x => x.id === c.id);
                if (b) b.stok -= c.qty;
            });
        } else {
            alert(data.message || 'Gagal menyimpan transaksi.');
        }
    } catch (err) {
        alert('Terjadi kesalahan jaringan.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="ph ph-money"></i> Bayar & Simpan';
        recalculate();
    }
}

function cetakNota() {
    if (lastTrxId) {
        window.open('/transaksi/nota-pdf/' + lastTrxId, '_blank');
    }
}

function newTransaction() {
    document.getElementById('successModal').style.display = 'none';
    resetCart();
}

function resetCart() {
    cart = [];
    document.getElementById('diskonInput').value = 0;
    document.getElementById('uangInput').value = 0;
    document.getElementById('searchInput').value = '';
    renderCart();
    renderBarangGrid();
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

document.getElementById('searchInput').addEventListener('input', function() {
    renderBarangGrid(this.value);
});

renderBarangGrid();
</script>
<?= $this->endSection() ?>
