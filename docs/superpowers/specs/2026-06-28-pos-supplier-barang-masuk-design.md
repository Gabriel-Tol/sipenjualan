# Design Spec — POS + Supplier + Barang Masuk

**Date:** 2026-06-28
**Status:** Approved
**Scope:** 3 integrated modules — Supplier Management, Barang Masuk (Stock Receiving), POS / Transaksi Penjualan

---

## 1. Overview

This spec covers the three core modules needed to make the application functional for daily operations:

1. **Supplier Management** — master data for pemasok
2. **Barang Masuk** — recording stock receipts from suppliers (auto-updates stock)
3. **POS / Transaksi Penjualan** — cashier interface for sales (auto-decreases stock, prints PDF receipt)

All modules share the same design system (Tailwind CDN + Phosphor Icons + warm monochrome tokens) established in the existing layout.

---

## 2. Database Schema

### 2.1 `supplier` — Data Pemasok

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK, AI) | Primary key |
| nama_supplier | VARCHAR(150) | Nama perusahaan/pemasok |
| alamat | TEXT | Alamat lengkap |
| no_telepon | VARCHAR(20) | Nomor telepon |
| nama_kontak | VARCHAR(100) | Nama PIC |
| email | VARCHAR(100) | Email (opsional) |
| created_at | DATETIME | Timestamp |
| updated_at | DATETIME | Timestamp |

### 2.2 `barang_masuk` — Header Penerimaan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK, AI) | Primary key |
| no_penerimaan | VARCHAR(30) | Unik, format `BMK-YYYYMMDD-NNNN` |
| supplier_id | INT (FK) | Relasi ke supplier |
| user_id | INT (FK) | Admin pencatat |
| tanggal_masuk | DATE | Tanggal penerimaan |
| total_nilai | DECIMAL(14,2) | Total nilai pengadaan |
| keterangan | TEXT | Catatan (opsional) |
| created_at | DATETIME | Timestamp |

### 2.3 `detail_barang_masuk` — Detail Item Penerimaan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK, AI) | Primary key |
| barang_masuk_id | INT (FK) | Relasi ke barang_masuk |
| barang_id | INT (FK) | Relasi ke barang |
| jumlah | INT | Jumlah diterima |
| harga_beli | DECIMAL(12,2) | Harga beli per satuan |
| subtotal | DECIMAL(14,2) | jumlah × harga_beli |

### 2.4 `transaksi` — Header Transaksi Penjualan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK, AI) | Primary key |
| no_transaksi | VARCHAR(30) | Unik, format `TRX-YYYYMMDD-NNNN` |
| user_id | INT (FK) | Kasir yang mencatat |
| tanggal_transaksi | DATETIME | Waktu transaksi |
| total_harga | DECIMAL(14,2) | Total sebelum diskon |
| diskon | DECIMAL(14,2) | Diskon nominal (default 0) |
| total_bayar | DECIMAL(14,2) | Yang harus dibayar |
| uang_diterima | DECIMAL(14,2) | Uang dari pelanggan |
| kembalian | DECIMAL(14,2) | Kembalian otomatis |
| catatan | TEXT | Catatan (opsional) |
| created_at | DATETIME | Timestamp |

### 2.5 `detail_transaksi` — Detail Item Penjualan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK, AI) | Primary key |
| transaksi_id | INT (FK) | Relasi ke transaksi |
| barang_id | INT (FK) | Relasi ke barang |
| nama_barang | VARCHAR(150) | Snapshot nama saat transaksi |
| harga_satuan | DECIMAL(12,2) | Snapshot harga jual saat transaksi |
| jumlah | INT | Kuantitas |
| subtotal | DECIMAL(14,2) | harga_satuan × jumlah |

### 2.6 `mutasi_stok` — Log Pergerakan Stok

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK, AI) | Primary key |
| barang_id | INT (FK) | Relasi ke barang |
| jenis_mutasi | ENUM | `masuk`, `keluar` |
| jumlah | INT | Kuantitas |
| stok_sebelum | INT | Stok sebelum mutasi |
| stok_sesudah | INT | Stok setelah mutasi |
| referensi_tabel | VARCHAR(50) | `barang_masuk` atau `transaksi` |
| referensi_id | INT | ID record referensi |
| keterangan | TEXT | Keterangan |
| created_at | DATETIME | Timestamp |

---

## 3. Module: Supplier Management

### 3.1 Routes

| Route | Method | Controller | Auth |
|-------|--------|-----------|------|
| `supplier` | GET | SupplierController::index | admin |
| `supplier/create` | GET | SupplierController::create | admin |
| `supplier` | POST | SupplierController::store | admin |
| `supplier/(:num)/edit` | GET | SupplierController::edit | admin |
| `supplier/(:num)` | PUT | SupplierController::update | admin |
| `supplier/(:num)` | DELETE | SupplierController::delete | admin |

### 3.2 Views

- `supplier/index.php` — Tabel supplier (nama, alamat, telepon, kontak) + Tambah button
- `supplier/_form.php` — Form: Nama Supplier, Alamat (textarea), No. Telepon, Nama Kontak, Email

### 3.3 Business Rules

- Tidak bisa hapus supplier yang punya record di `barang_masuk`
- Email opsional — boleh kosong

### 3.4 Sidebar

Tambah link "Supplier" di sidebar:
```
ph-truck  Supplier
```

---

## 4. Module: Barang Masuk (Penerimaan dari Supplier)

### 4.1 Routes

| Route | Method | Controller | Auth |
|-------|--------|-----------|------|
| `barang-masuk` | GET | BarangMasukController::index | admin |
| `barang-masuk/create` | GET | BarangMasukController::create | admin |
| `barang-masuk` | POST | BarangMasukController::store | admin |
| `barang-masuk/(:num)` | GET | BarangMasukController::show | admin |

### 4.2 Views

- `barang_masuk/index.php` — Tabel riwayat penerimaan
- `barang_masuk/create.php` — Form: select supplier, tanggal, tabel item dinamis
- `barang_masuk/show.php` — Detail penerimaan (read-only)

### 4.3 Business Rules

- No penerimaan auto-generate: `BMK-YYYYMMDD-NNNN`
- Saat simpan: insert header + detail + update stok + catat mutasi

### 4.4 Sidebar

```
ph-package-plus  Barang Masuk
```

---

## 5. Module: POS / Transaksi Penjualan

### 5.1 Routes

| Route | Method | Controller | Auth |
|-------|--------|-----------|------|
| `pos` | GET | TransaksiController::pos | admin |
| `transaksi` | GET | TransaksiController::index | admin |
| `transaksi/(:num)` | GET | TransaksiController::show | admin |
| `transaksi/store` | POST | TransaksiController::store | admin |
| `transaksi/(:num)/nota` | GET | TransaksiController::notaPdf | admin |

### 5.2 POS Page Layout

Split-screen (desktop):
- Left (60%): AJAX search + results
- Right (40%): Cart + payment

### 5.3 Business Rules

- AJAX search: filter by nama_barang or kode_sku, stok > 0 only
- Cart: stored in browser JS, add/increment/modify qty
- Diskon: nominal Rp per transaksi
- On submit: validate stok, insert transaksi + detail, update stok, record mutasi
-Nota PDF: A5 via DomPDF

### 5.4 Sidebar

```
ph-shopping-cart  Transaksi
```

---

## 6. Mutasi Stok

Auto-record during barang masuk (masuk) and transaksi (keluar).
View: `stok/mutasi.php` — log table with filters.

---

## 7. Dependencies

`composer require dompdf/dompdf`

---

## 8. Implementation Order

1. Install DomPDF
2. Migrations
3. Supplier module
4. Barang Masuk module
5. Mutasi Stok
6. POS module
7. Nota PDF
8. Sidebar update
9. Verification
