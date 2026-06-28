<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Transaksi Penjualan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
    <h1 style="font-family:var(--font-serif);font-size:1.75rem;font-weight:600;color:var(--text-primary)">Kasir / POS</h1>
    <div style="display:flex;gap:0.5rem;align-items:center">
        <span id="trxCount" style="font-size:0.8125rem;color:var(--text-tertiary)">0 transaksi hari ini</span>
        <a href="/transaksi" class="btn-ghost">
            <i class="ph ph-clock-counter-clockwise"></i> Riwayat
        </a>
    </div>
</div>

<div id="posLayout" style="display:grid;grid-template-columns:1fr 400px;gap:1.5rem;height:calc(100vh - 160px)">
    <!-- Left: Search & Items -->
    <div style="display:flex;flex-direction:column;min-height:0">
        <div style="position:relative;margin-bottom:1rem">
            <i class="ph ph-magnifying-glass" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-tertiary);font-size:1.125rem;pointer-events:none"></i>
            <input type="text" id="searchInput" placeholder="Cari barang berdasarkan nama atau SKU..."
                   style="width:100%;padding:0.75rem 1rem 0.75rem 2.75rem;border:1px solid var(--border-light);border-radius:var(--radius-md);font-size:0.9375rem;color:var(--text-primary);background:var(--bg-card);transition:border-color 150ms ease"
                   onfocus="this.style.borderColor='var(--text-primary)'" onblur="this.style.borderColor='var(--border-light)'">
        </div>
        <div id="barangGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:0.75rem;overflow-y:auto;padding-right:0.5rem;flex:1">
            <!-- Items rendered by JS -->
        </div>
    </div>

    <!-- Right: Cart -->
    <div class="card" style="display:flex;flex-direction:column;padding:0;overflow:hidden">
        <!-- Cart Header -->
        <div style="padding:1rem 1.25rem;border-bottom:1px solid var(--border-light);display:flex;justify-content:space-between;align-items:center">
            <h3 style="font-size:0.9375rem;font-weight:600;color:var(--text-primary)">
                <i class="ph ph-shopping-cart" style="margin-right:0.375rem"></i> Keranjang
            </h3>
            <span id="cartCount" style="font-size:0.8125rem;color:var(--text-tertiary)">0 item</span>
        </div>

        <!-- Cart Items -->
        <div id="cartItems" style="flex:1;overflow-y:auto;padding:0.75rem 1.25rem;min-height:120px">
            <div id="emptyCart" style="text-align:center;padding:2rem 1rem;color:var(--text-tertiary)">
                <i class="ph ph-shopping-cart" style="font-size:2rem;margin-bottom:0.5rem;display:block"></i>
                <p style="font-size:0.875rem">Keranjang kosong</p>
            </div>
        </div>

        <!-- Payment Summary -->
        <div style="border-top:1px solid var(--border-light);padding:1rem 1.25rem">
            <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem">
                <span style="font-size:0.8125rem;color:var(--text-secondary)">Subtotal</span>
                <span id="subtotalDisplay" style="font-size:0.875rem;font-variant-numeric:tabular-nums">Rp 0</span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem">
                <span style="font-size:0.8125rem;color:var(--text-secondary)">Diskon (Rp)</span>
                <input type="number" id="diskonInput" value="0" min="0"
                       style="width:120px;text-align:right;padding:0.375rem 0.5rem;border:1px solid var(--border-light);border-radius:var(--radius-sm);font-size:0.875rem;color:var(--text-primary);background:var(--bg-card)"
                       oninput="recalculate()">
            </div>
            <div style="border-top:1px solid var(--border-light);padding-top:0.75rem;margin-bottom:0.75rem">
                <div style="display:flex;justify-content:space-between">
                    <span style="font-size:0.9375rem;font-weight:600;color:var(--text-primary)">Total</span>
                    <span id="totalDisplay" style="font-size:1.125rem;font-weight:600;color:var(--text-primary);font-variant-numeric:tabular-nums">Rp 0</span>
                </div>
            </div>

            <div style="margin-bottom:0.75rem">
                <label style="font-size:0.8125rem;color:var(--text-secondary);display:block;margin-bottom:0.375rem">Uang Diterima</label>
                <input type="number" id="uangInput" value="0" min="0" placeholder="0"
                       style="width:100%;padding:0.625rem 0.75rem;border:1px solid var(--border-light);border-radius:var(--radius-sm);font-size:0.9375rem;color:var(--text-primary);background:var(--bg-card);font-variant-numeric:tabular-nums"
                       oninput="recalculate()">
            </div>

            <div style="margin-bottom:1rem;padding:0.625rem;border-radius:var(--radius-sm);background:var(--bg-subtle)">
                <div style="display:flex;justify-content:space-between">
                    <span style="font-size:0.8125rem;color:var(--text-secondary)">Kembalian</span>
                    <span id="kembalianDisplay" style="font-size:0.9375rem;font-weight:500;color:var(--text-primary);font-variant-numeric:tabular-nums">Rp 0</span>
                </div>
            </div>

            <button id="btnBayar" onclick="submitTransaction()" class="btn-primary" style="width:100%;justify-content:center;padding:0.75rem;font-size:0.9375rem;margin-bottom:0.5rem" disabled>
                <i class="ph ph-money"></i> Bayar & Simpan
            </button>
            <button onclick="resetCart()" class="btn-ghost" style="width:100%;justify-content:center">
                <i class="ph ph-arrow-clockwise"></i> Transaksi Baru
            </button>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" style="display:none;position:fixed;inset:0;z-index:200;background:rgba(0,0,0,0.5);justify-content:center;align-items:center">
    <div class="card" style="max-width:400px;width:90%;text-align:center;padding:2rem">
        <div style="width:56px;height:56px;border-radius:50%;background:var(--accent-success-bg);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem">
            <i class="ph ph-check-circle" style="font-size:1.75rem;color:var(--accent-success)"></i>
        </div>
        <h3 style="font-size:1.125rem;font-weight:600;color:var(--text-primary);margin-bottom:0.5rem">Transaksi Berhasil!</h3>
        <p id="successNoTrx" style="font-size:0.875rem;color:var(--text-secondary);margin-bottom:1.5rem"></p>
        <div style="display:flex;gap:0.75rem;justify-content:center">
            <button onclick="cetakNota()" class="btn-primary" style="padding:0.625rem 1.25rem">
                <i class="ph ph-receipt"></i> Cetak Nota
            </button>
            <button onclick="newTransaction()" class="btn-ghost" style="padding:0.625rem 1.25rem">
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
        transition: border-color 150ms ease, box-shadow 150ms ease;
    }
    .barang-card:hover {
        border-color: var(--border-medium);
        box-shadow: var(--shadow-sm);
    }
    .barang-card .nama {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .barang-card .info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    .barang-card .stok {
        font-size: 0.75rem;
        color: var(--text-secondary);
    }
    .barang-card .harga {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-primary);
        font-variant-numeric: tabular-nums;
    }
    .barang-card .btn-tambah {
        width: 100%;
        padding: 0.375rem;
        font-size: 0.8125rem;
        font-weight: 500;
        border: 1px solid var(--border-light);
        border-radius: var(--radius-sm);
        background: var(--bg-card);
        color: var(--text-primary);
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
    }
    .cart-item {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        padding: 0.625rem 0;
        border-bottom: 1px solid var(--border-light);
    }
    .cart-item:last-child { border-bottom: none; }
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
        font-size: 0.75rem;
        color: var(--text-secondary);
        font-variant-numeric: tabular-nums;
    }
    .cart-item .item-subtotal {
        font-size: 0.8125rem;
        font-weight: 500;
        color: var(--text-primary);
        font-variant-numeric: tabular-nums;
        text-align: right;
        min-width: 80px;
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
        background: var(--border-light);
        color: var(--text-primary);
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
        font-weight: 600;
    }
    @media (max-width: 900px) {
        #posLayout { grid-template-columns: 1fr !important; }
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
        grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:3rem;color:var(--text-tertiary);font-size:0.875rem">Barang tidak ditemukan</div>';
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
    const barang = BARANG_DATA.find(b => b.id === barangId);
    if (!barang) return;

    const existing = cart.find(c => c.id === barangId);
    if (existing) {
        if (existing.qty < barang.stok) {
            existing.qty++;
        }
    } else {
        cart.push({
            id: barang.id,
            nama: barang.nama_barang,
            harga_jual: Number(barang.harga_jual),
            stok: barang.stok,
            qty: 1
        });
    }
    renderCart();
}

function updateQty(barangId, delta) {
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
    cart = cart.filter(c => c.id !== barangId);
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cartItems');
    const emptyMsg = document.getElementById('emptyCart');
    const countEl = document.getElementById('cartCount');

    if (cart.length === 0) {
        container.innerHTML = '';
        container.appendChild(emptyMsg.cloneNode(true));
        countEl.textContent = '0 item';
        recalculate();
        return;
    }

    countEl.textContent = cart.length + ' item';

    container.innerHTML = cart.map(item => {
        const sub = item.harga_jual * item.qty;
        return `
            <div class="cart-item">
                <div class="item-info">
                    <div class="item-name" title="${escapeHtml(item.nama)}">${escapeHtml(item.nama)}</div>
                    <div class="item-price">${formatRp(item.harga_jual)}</div>
                </div>
                <div class="qty-control">
                    <button class="qty-btn" onclick="updateQty(${item.id}, -1)">−</button>
                    <input type="number" class="qty-value" value="${item.qty}" min="1" max="${item.stok}"
                           onchange="setQty(${item.id}, this.value)" onblur="setQty(${item.id}, this.value)">
                    <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                </div>
                <div class="item-subtotal">${formatRp(sub)}</div>
                <button class="btn-remove" onclick="removeItem(${item.id})" title="Hapus">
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
    btnBayar.disabled = cart.length === 0 || uang < total || uang <= 0;
}

async function submitTransaction() {
    if (cart.length === 0) return;

    const btn = document.getElementById('btnBayar');
    btn.disabled = true;
    btn.innerHTML = '<i class="ph ph-spinner"></i> Memproses...';

    const payload = {
        items: cart.map(c => ({ barang_id: c.id, jumlah: c.qty })),
        diskon: parseFloat(document.getElementById('diskonInput').value) || 0,
        uang_diterima: parseFloat(document.getElementById('uangInput').value) || 0,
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

            // Update stok di data lokal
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
