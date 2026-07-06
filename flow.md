# Alur & Fitur Aplikasi Toko Sinar Laris

> **Sistem Informasi Penjualan dan Stok Barang**
> Versi 1.1 — Juni 2026

---

## Daftar Isi

1. [Ringkasan Sistem](#1-ringkasan-sistem)
2. [Role Pengguna](#2-role-pengguna)
3. [Alur Login](#3-alur-login)
4. [Dashboard](#4-dashboard)
5. [Manajemen Barang](#5-manajemen-barang)
6. [Manajemen Kategori](#6-manajemen-kategori)
7. [Manajemen Supplier](#7-manajemen-supplier)
8. [Barang Masuk (Penerimaan)](#8-barang-masuk-penerimaan)
9. [Transaksi Penjualan (POS)](#9-transaksi-penjualan-pos)
10. [Mutasi Stok](#10-mutasi-stok)
11. [Cetak Nota Penjualan](#11-cetak-nota-penjualan)
12. [Teknologi & Arsitektur](#12-teknologi--arsitektur)

---

## 1. Ringkasan Sistem

Aplikasi ini adalah **sistem kasir digital** untuk mengelola:

- **Penjualan barang** (kasir/POS)
- **Stok barang** secara real-time
- **Data supplier** dan penerimaan barang
- **Laporan mutasi stok** (barang masuk & keluar)

**Keunggulan:**
- Stok otomatis bertambah saat barang masuk dari supplier
- Stok otomatis berkurang saat terjadi penjualan
- Semua pergerakan stok tercatat otomatis (log)
- Cetak nota penjualan dalam format PDF (A5)
- Auto-numbering untuk SKU, nomor penerimaan, dan nomor transaksi

---

## 2. Role Pengguna

| Role | Akses | Keterangan |
|------|-------|------------|
| **Admin** | Full akses | Bisa menjual, mengelola stok, supplier, dan semua fitur |
| **Pemilik** | Hanya baca | Melihat dashboard dan laporan saja |

> Saat ini yang aktif adalah role **Admin**.

---

## 3. Alur Login

```
┌─────────────────┐     ┌──────────────────┐     ┌─────────────┐
│   Buka App      │ ──▶ │  Split-Screen    │ ──▶ │  Dashboard  │
│                 │     │  Login Form      │     │  (Admin)    │
│                 │     │  Username +      │     │             │
│                 │     │  Password        │     │             │
└─────────────────┘     └──────────────────┘     └─────────────┘
                              │
                              │ Login gagal
                              ▼
                        ┌──────────────────┐
                        │  Pesan Error     │
                        │  "Username atau  │
                        │  sandi salah"    │
                        └──────────────────┘
```

**Desain Login:**
- Split-screen layout: branding di kiri, form di kanan
- Branding menampilkan logo toko dan tagline
- Form dengan validasi real-time
- Username-based login (bukan email)

**Langkah:**
1. Buka aplikasi → halaman login muncul
2. Masukkan **username** dan **password**
3. Klik **"Masuk"**
4. Jika benar → masuk ke Dashboard
5. Jika salah → muncul pesan error

---

## 4. Dashboard

Dashboard adalah halaman utama yang menampilkan ringkasan data:

```
┌──────────────────────────────────────────────────────────┐
│                    DASHBOARD                             │
├────────────┬────────────┬────────────┬───────────────────┤
│ Total      │ Stok       │ Transaksi  │ Total             │
│ Barang     │ Kritis     │ Hari Ini   │ Kategori          │
│    128     │     5      │     23     │     12            │
├────────────┴────────────┴────────────┴───────────────────┤
│                                                          │
│  ┌─ Barang Terbaru ──────────┐  ┌─ Stok Kritis ────────┐│
│  │  BRG-001  Beras    50    │  │  ● Gula    (stok: 3) ││
│  │  BRG-002  Gula     30    │  │  ● Minyak  (stok: 5) ││
│  │  BRG-003  Minyak   45    │  │  ● Tepung  (stok: 2) ││
│  └──────────────────────────┘  └───────────────────────┘│
└──────────────────────────────────────────────────────────┘
```

**Informasi yang ditampilkan:**
- **Total Barang** — jumlah semua barang yang aktif
- **Stok Kritis** — barang yang stoknya di bawah minimum (perlu diisi ulang)
- **Transaksi Hari Ini** — jumlah transaksi penjualan hari ini
- **Total Kategori** — jumlah kategori barang
- **Barang Terbaru** — daftar barang yang baru ditambahkan
- **Stok Kritis** — detail barang yang perlu restok

---

## 5. Manajemen Barang

### 5.1 Daftar Barang

```
┌──────────────────────────────────────────────────────────────┐
│  Daftar Barang                          [+ Tambah Barang]   │
├──────────────────────────────────────────────────────────────┤
│  🔍 Cari barang...                                          │
├─────┬──────────────┬────────────┬──────────┬────────┬───────┤
│  #  │ SKU          │ Nama       │ Kategori │ Harga  │ Stok  │
├─────┼──────────────┼────────────┼──────────┼────────┼───────┤
│  1  │ BRG-2026...  │ Beras 5kg  │ Sembako  │ 15.000 │ ● 50  │
│  2  │ BRG-2026...  │ Gula 1kg   │ Sembako  │ 12.000 │ ● 30  │
│  3  │ BRG-2026...  │ Minyak 1L  │ Sembako  │ 18.000 │ ◐ 5   │
│  4  │ BRG-2026...  │ Teh Celup  │ Minuman  │  5.000 │ ○ 0   │
└─────┴──────────────┴────────────┴──────────┴────────┴───────┘
                                                           ● Aman
Status Stok:                                            ◐ Kritis
  ● Aman (stok > minimum)                               ○ Habis
  ◐ Kritis (stok ≤ minimum)
  ○ Habis (stok = 0)
```

### 5.2 Tambah/Edit Barang

```
┌──────────────────────────────────────────────────────────────┐
│  Tambah Barang                                               │
├────────────────────────────┬─────────────────────────────────┤
│  Kode SKU                  │  Harga Beli                     │
│  [Otomatis (Generate)]     │  [Rp 10.000          ]          │
│  (tidak bisa diedit)       │                                 │
│                            │  Harga Jual                     │
│  Nama Barang *             │  [Rp 15.000          ]          │
│  [Beras Premium 5kg    ]   │                                 │
│                            │  Stok                           │
│  Kategori *                │  [50                  ]          │
│  [▾ Sembako           ]   │                                 │
│                            │  Stok Minimum                   │
│  Satuan *                  │  [10                  ]          │
│  [▾ kg                ]   │                                 │
│                            │  Foto Barang                    │
│                            │  [📷 Pilih File]               │
├────────────────────────────┴─────────────────────────────────┤
│  [💾 Simpan]  [↩ Batal]                                     │
└──────────────────────────────────────────────────────────────┘
```

**Yang perlu diisi:**
- **Nama Barang** — nama produk (wajib)
- **Kategori** — pilih dari daftar kategori (wajib)
- **Satuan** — kg, liter, pcs, atau karton (wajib)
- **Harga Beli** — harga modal dari supplier (wajib)
- **Harga Jual** — harga jual ke pelanggan (wajib)
- **Stok** — jumlah stok saat ini (wajib)
- **Stok Minimum** — batas minimum untuk alert stok kritis (wajib)
- **Foto Barang** — upload foto produk (opsional, max 2MB, jpg/jpeg/png/webp)

**Kode SKU** di-generate otomatis: `BRG-YYYYMMDD-NNNN`
- Format: prefix `BRG` + tanggal + nomor urut 4 digit
- Contoh: `BRG-20260628-0001`
- Auto-generated saat insert, tidak bisa diedit manual

### 5.3 Detail Barang

Halaman detail menampilkan:
- Foto barang (jika ada)
- Informasi lengkap: SKU, nama, kategori, harga beli/jual, stok, satuan
- Status stok dengan indikator warna (Habis/Kritis/Aman)
- Tombol Edit dan Kembali

---

## 6. Manajemen Kategori

```
┌──────────────────────────────────────────────────────────────┐
│  Daftar Kategori                        [+ Tambah Kategori] │
├─────┬──────────────────┬──────────────┬─────────────────────┤
│  #  │ Nama Kategori    │ Deskripsi    │ Aksi                │
├─────┼──────────────────┼──────────────┼─────────────────────┤
│  1  │ Sembako         │ Beras, gula  │ ✏️ Edit  🗑️ Hapus  │
│  2  │ Minuman         │ Teh, kopi    │ ✏️ Edit  🗑️ Hapus  │
│  3  │ Snack           │ Keripik      │ ✏️ Edit  🗑️ Hapus  │
│  4  │ Bumbu Dapur     │ Garam,merica │ ✏️ Edit  🗑️ Hapus  │
│  5  │ Kebersihan      │ Sabun, sampo │ ✏️ Edit  🗑️ Hapus  │
└─────┴──────────────────┴──────────────┴─────────────────────┘
```

**Fitur:**
- Tambah kategori baru (nama + deskripsi)
- Edit nama & deskripsi kategori
- Hapus kategori (tidak bisa jika masih dipakai oleh barang)

---

## 7. Manajemen Supplier

```
┌──────────────────────────────────────────────────────────────┐
│  Daftar Supplier                        [+ Tambah Supplier] │
├─────┬──────────────────┬────────────┬──────────┬────────────┤
│  #  │ Nama Supplier    │ Alamat     │ Telepon  │ Kontak     │
├─────┼──────────────────┼────────────┼──────────┼────────────┤
│  1  │ PT Sembako Jaya │ Jl. Merdeka│ 0812...  │ Budi       │
│  2  │ UD Makmur       │ Jl. Sudirman│ 0813... │ Andi       │
└─────┴──────────────────┴────────────┴──────────┴────────────┘
```

**Data yang disimpan:**
- Nama Supplier (wajib)
- Alamat
- No. Telepon
- Nama Kontak (PIC)
- Email (opsional)

---

## 8. Barang Masuk (Penerimaan)

Fitur untuk mencatat penerimaan barang dari supplier. **Stok otomatis bertambah** setelah penerimaan disimpan.

### 8.1 Alur

```
┌──────────────┐     ┌──────────────┐     ┌──────────────┐
│  Klik "Barang│ ──▶ │  Isi Form    │ ──▶ │  Simpan      │
│  Masuk"      │     │  Penerimaan  │     │              │
└──────────────┘     └──────────────┘     └──────┬───────┘
                                                  │
                         ┌────────────────────────┤
                         ▼                        ▼
                  ┌──────────────┐        ┌──────────────┐
                  │  Stok Barang │        │  Mutasi Stok │
                  │  BERTAMBAH   │        │  Tercatat    │
                  │  (+jumlah)   │        │  (log masuk) │
                  └──────────────┘        └──────────────┘
```

### 8.2 Form Penerimaan

```
┌──────────────────────────────────────────────────────────────┐
│  Tambah Penerimaan Barang                                     │
├──────────────────────────────────────────────────────────────┤
│  Informasi Penerimaan                                         │
│  Supplier    [▾ PT Sembako Jaya        ]                    │
│  Tanggal     [📅 28/06/2026            ]                    │
│  Keterangan  [Nomor surat jalan: SJ-001]                    │
├──────────────────────────────────────────────────────────────┤
│  Detail Items                                                 │
│  Barang          │ Harga Beli  │ Jumlah │ Subtotal           │
│  [▾ Beras Premium]│ [Rp 12.000]│ [20  ] │ Rp 240.000       │
│  [▾ Gula Pasir  ] │ [Rp 9.000 ]│ [15  ] │ Rp 135.000       │
│  [+ Tambah Item]                                             │
│                                          Total: Rp 375.000   │
├──────────────────────────────────────────────────────────────┤
│  [💾 Simpan Penerimaan]  [↩ Batal]                           │
└──────────────────────────────────────────────────────────────┘
```

**Yang terjadi saat menyimpan:**
1. **No Penerimaan** di-generate otomatis: `BMK-YYYYMMDD-NNNN`
2. Data penerimaan tersimpan (header + detail)
3. **Stok barang otomatis bertambah** sesuai jumlah yang diterima
4. **Mutasi stok tercatat** sebagai log "barang masuk"
5. Redirect ke daftar barang masuk dengan pesan sukses

---

## 9. Transaksi Penjualan (POS)

Fitur utama kasir untuk memproses penjualan.

### 9.1 Alur Penjualan

```
┌──────────────┐     ┌──────────────┐     ┌──────────────┐
│  Cari Barang │ ──▶ │  Tambah ke   │ ──▶ │  Input Jumlah │
│  (Ketik nama │     │  Keranjang   │     │              │
│   atau SKU)  │     │              │     │              │
└──────────────┘     └──────────────┘     └──────┬───────┘
                                                  │
                         ┌────────────────────────┤
                         ▼                        ▼
                  ┌──────────────┐        ┌──────────────┐
                  │  Ulangi      │        │  Bayar       │
                  │  langkah 1-3 │        │              │
                  │  (tambah     │        └──────┬───────┘
                  │   barang)    │               │
                  └──────────────┘               ▼
                                          ┌──────────────┐
                                          │  Cetak Nota  │
                                          │  (PDF)       │
                                          └──────────────┘
```

### 9.2 Layar POS

```
┌─────────────────────────────────────────────────────────────────────┐
│  Kasir / POS                                        [📋 Riwayat]  │
├─────────────────────────────────────┬───────────────────────────────┤
│  🔍 Cari barang...                  │  🛒 Keranjang (3 item)       │
├─────────────────────────────────────┤                               │
│                                     │  ┌───────────────────────┐   │
│  ┌─────────────┐ ┌─────────────┐   │  │ Beras 5kg      ×2    │   │
│  │ Beras 5kg   │ │ Gula 1kg    │   │  │ Rp 15.000  30.000    │   │
│  │ Stok: 50    │ │ Stok: 30    │   │  │ [−] [2] [+]     [×]  │   │
│  │ Rp 15.000   │ │ Rp 12.000   │   │  ├───────────────────────┤   │
│  │ [ + Tambah ] │ │ [ + Tambah ] │   │  │ Gula 1kg       ×1    │   │
│  └─────────────┘ └─────────────┘   │  │ Rp 12.000  12.000    │   │
│                                     │  │ [−] [1] [+]     [×]  │   │
│  ┌─────────────┐ ┌─────────────┐   │  ├───────────────────────┤   │
│  │ Minyak 1L   │ │ Teh Celup   │   │  │ Minyak 1L      ×3    │   │
│  │ Stok: 45    │ │ Stok: 20    │   │  │ Rp 18.000  54.000    │   │
│  │ Rp 18.000   │ │ Rp  5.000   │   │  │ [−] [3] [+]     [×]  │   │
│  │ [ + Tambah ] │ │ [ + Tambah ] │   │  └───────────────────────┘   │
│  └─────────────┘ └─────────────┘   │                               │
│                                     │  Subtotal        Rp 96.000   │
│                                     │  Diskon (Rp)    [-2.000]    │
│                                     │  ─────────────────────────   │
│                                     │  Total           Rp 94.000   │
│                                     │                               │
│                                     │  UANG DITERIMA  [100.000]   │
│                                     │  KEMBALIAN        Rp 6.000   │
│                                     │                               │
│                                     │  [💰 Bayar & Simpan]         │
│                                     │  [🔄 Transaksi Baru]         │
└─────────────────────────────────────┴───────────────────────────────┘
```

### 9.3 Langkah-Langkah

1. **Cari barang** — ketik nama atau SKU barang di kolom pencarian
2. **Tambah ke keranjang** — klik tombol "Tambah" pada barang yang dipilih
3. **Atur jumlah** — gunakan tombol [+] [−] atau ketik langsung
4. **Ulangi** — tambah barang lain jika perlu
5. **Diskon** — masukkan diskon nominal (opsional)
6. **Bayar** — masukkan uang yang diterima dari pelanggan
7. **Kembalian** dihitung otomatis
8. **Klik "Bayar & Simpan"** — transaksi tersimpan, stok berkurang otomatis

### 9.4 Validasi Pembayaran

Saat klik "Bayar & Simpan", sistem melakukan validasi:
- Keranjang tidak boleh kosong
- Uang diterima harus lebih dari 0
- Uang diterima harus >= total bayar

Jika validasi gagal, muncul alert dengan pesan yang jelas dan input field auto-focus.

### 9.5 Yang Terjadi Saat "Bayar & Simpan"

1. ✅ **No Transaksi** di-generate: `TRX-YYYYMMDD-NNNN`
2. ✅ Data transaksi tersimpan (no transaksi, total, bayar, kembalian)
3. ✅ Detail item tersimpan (nama, harga, jumlah per item)
4. ✅ **Stok barang berkurang** otomatis
5. ✅ **Mutasi stok tercatat** sebagai log "keluar"
6. ✅ Muncul popup sukses dengan pilihan cetak nota

### 9.6 Transaksi Berhasil

```
┌──────────────────────────────────────┐
│            ✓ Berhasil!               │
│                                      │
│     No. TRX-20260628-0001            │
│                                      │
│   [📄 Cetak Nota]  [🔄 Baru]        │
└──────────────────────────────────────┘
```

---

## 10. Mutasi Stok

Halaman untuk melihat **log semua pergerakan stok** (barang masuk & keluar).

```
┌──────────────────────────────────────────────────────────────────────┐
│  Mutasi Stok                                                         │
├──────────────────────────────────────────────────────────────────────┤
│  Waktu            │ Barang      │ Jenis  │ Jumlah │ Stok            │
│                   │             │        │        │ Sebelum→Sesudah │
├───────────────────┼─────────────┼────────┼────────┼─────────────────┤
│  28/06 14:30      │ Beras 5kg   │ ▲ Masuk│ +20   │ 30 → 50        │
│  28/06 14:35      │ Gula 1kg    │ ▲ Masuk│ +15   │ 15 → 30        │
│  28/06 15:00      │ Beras 5kg   │ ▼ Keluar│ -2   │ 50 → 48        │
│  28/06 15:00      │ Gula 1kg    │ ▼ Keluar│ -1   │ 30 → 29        │
│  28/06 15:00      │ Minyak 1L   │ ▼ Keluar│ -3   │ 45 → 42        │
└──────────────────────────────────────────────────────────────────────┘
```

**Informasi yang tercatat:**
- **Waktu** — kapan pergerakan terjadi
- **Barang** — nama barang yang bergerak
- **Jenis** — ▲ Masuk (dari supplier) atau ▼ Keluar (penjualan)
- **Jumlah** — berapa banyak
- **Stok Sebelum → Sesudah** — perubahan stok
- **Referensi** — ID transaksi atau penerimaan terkait

---

## 11. Cetak Nota Penjualan

Setelah transaksi berhasil, Anda bisa cetak nota dalam format PDF (A5).

### Contoh Nota

```
┌─────────────────────────────┐
│      TOKO SINAR LARIS       │
│   Jl. Contoh No. 123       │
│   Telp: 0812-3456-7890     │
├─────────────────────────────┤
│ No: TRX-20260628-0001      │
│ Tgl: 28/06/2026 14:30      │
│ Kasir: Admin                │
├─────────────────────────────┤
│ Beras 5kg     2    30.000   │
│ Gula 1kg      1    12.000   │
│ Minyak 1L     3    54.000   │
├─────────────────────────────┤
│ Subtotal      Rp   96.000   │
│ Diskon        Rp   -2.000   │
│ Total         Rp   94.000   │
│ Bayar         Rp  100.000   │
│ Kembalian     Rp    6.000   │
├─────────────────────────────┤
│   Terima kasih atas         │
│   kunjungan Anda!           │
└─────────────────────────────┘
```

**Format:**
- Paper size: A5 portrait
- Renderer: Dompdf
- Output: PDF inline di browser (bukan download)

---

## 12. Teknologi & Arsitektur

### Tech Stack

| Komponen | Teknologi |
|----------|-----------|
| Framework | CodeIgniter 4.7.x |
| Auth | CodeIgniter Shield |
| Database | MySQL 8 |
| Frontend | Tailwind CSS (CDN) |
| Icons | Phosphor Icons |
| Font | Playfair Display (serif) + System Sans |
| PDF | Dompdf |

### Struktur File

```
app/
├── Config/
│   ├── Auth.php          # Shield auth config
│   ├── Routes.php        # Semua routing
│   └── Filters.php       # Middleware auth
├── Controllers/
│   ├── Auth/             # Login controller override
│   ├── BarangController.php
│   ├── BarangMasukController.php
│   ├── DashboardController.php
│   ├── StokController.php
│   ├── SupplierController.php
│   └── TransaksiController.php
├── Database/
│   └── Migrations/       # 8 tabel + seeder
├── Models/
│   ├── BarangModel.php
│   ├── BarangMasukModel.php
│   ├── DetailBarangMasukModel.php
│   ├── DetailTransaksiModel.php
│   ├── MutasiStokModel.php
│   ├── SupplierModel.php
│   └── TransaksiModel.php
├── Views/
│   ├── Auth/             # Login page
│   ├── barang/           # CRUD barang
│   ├── barang_masuk/     # Penerimaan
│   ├── dashboard/        # Dashboard
│   ├── kategori/         # CRUD kategori
│   ├── layouts/          # Main layout
│   ├── stok/             # Mutasi stok
│   ├── supplier/         # CRUD supplier
│   └── transaksi/        # POS + riwayat
public/
└── assets/
    └── uploads/barang/   # Foto produk
```

### Database Schema

```
┌──────────────┐     ┌──────────────────┐     ┌──────────────┐
│    users     │     │  barang_masuk    │     │  transaksi   │
│  (Shield)    │     │  - no_penerimaan │     │  - no_trx    │
│              │     │  - supplier_id   │     │  - user_id   │
└──────────────┘     │  - user_id       │     │  - total     │
                     └────────┬─────────┘     └──────┬───────┘
                              │                      │
                     ┌────────┴─────────┐     ┌──────┴───────┐
                     │ detail_barang_   │     │ detail_      │
                     │ masuk            │     │ transaksi    │
                     └──────────────────┘     └──────────────┘

┌──────────────┐     ┌──────────────────┐     ┌──────────────┐
│   barang     │     │ kategori_barang  │     │   supplier   │
│  - kode_sku  │     │  - nama_kategori │     │  - nama      │
│  - stok      │     └──────────────────┘     │  - alamat    │
└──────────────┘                              └──────────────┘

┌──────────────┐
│ mutasi_stok  │  (log otomatis semua pergerakan)
│  - jenis     │  (masuk/keluar)
│  - jumlah    │
│  - stok_     │
│    sebelum   │
│  - stok_     │
│    sesudah   │
└──────────────┘
```

---

## Ringkasan Alur Utama

```
┌─────────────────────────────────────────────────────────────────┐
│                        ALUR SISTEM                              │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  ┌──────────┐    ┌──────────┐    ┌──────────┐    ┌──────────┐  │
│  │ Supplier  │──▶│  Barang  │──▶│   POS    │──▶│  Cetak  │  │
│  │ (Data)    │    │  Masuk   │    │ (Kasir)  │    │  Nota   │  │
│  └──────────┘    └────┬─────┘    └────┬─────┘    └──────────┘  │
│                       │               │                         │
│                       ▼               ▼                         │
│                ┌─────────────────────────────┐                  │
│                │        STOK BARANG          │                  │
│                │  ▲ Masuk    ▼ Keluar        │                  │
│                └─────────────┬───────────────┘                  │
│                              │                                  │
│                              ▼                                  │
│                ┌─────────────────────────────┐                  │
│                │       MUTASI STOK           │                  │
│                │    (Log Pergerakan)         │                  │
│                └─────────────────────────────┘                  │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

**Arti:**
1. **Supplier** — data pemasok barang
2. **Barang Masuk** — penerimaan barang dari supplier → stok bertambah
3. **POS** — penjualan ke pelanggan → stok berkurang
4. **Cetak Nota** — bukti transaksi untuk pelanggan
5. **Mutasi Stok** — log otomatis semua pergerakan stok

---

## URL Halaman

| Halaman | URL | Method |
|---------|-----|--------|
| Login | `/login` | GET/POST |
| Dashboard | `/` | GET |
| Daftar Barang | `/barang` | GET |
| Tambah Barang | `/barang/create` | GET |
| Simpan Barang | `/barang` | POST |
| Detail Barang | `/barang/{id}` | GET |
| Edit Barang | `/barang/{id}/edit` | GET |
| Update Barang | `/barang/{id}` | PUT |
| Hapus Barang | `/barang/{id}` | DELETE |
| Daftar Kategori | `/kategori` | GET |
| Daftar Supplier | `/supplier` | GET |
| Barang Masuk | `/barang-masuk` | GET |
| Tambah Penerimaan | `/barang-masuk/create` | GET |
| Simpan Penerimaan | `/barang-masuk` | POST |
| Detail Penerimaan | `/barang-masuk/{id}` | GET |
| Kasir / POS | `/transaksi/pos` | GET |
| Simpan Transaksi | `/transaksi/store` | POST |
| Riwayat Transaksi | `/transaksi` | GET |
| Detail Transaksi | `/transaksi/{id}` | GET |
| Cetak Nota PDF | `/transaksi/nota-pdf/{id}` | GET |
| Mutasi Stok | `/stok/mutasi` | GET |
| Logout | `/logout` | GET |

---

## Auto-Numbering

| Entity | Format | Contoh |
|--------|--------|--------|
| SKU Barang | `BRG-YYYYMMDD-NNNN` | `BRG-20260628-0001` |
| No Penerimaan | `BMK-YYYYMMDD-NNNN` | `BMK-20260628-0001` |
| No Transaksi | `TRX-YYYYMMDD-NNNN` | `TRX-20260628-0001` |

---

## Fitur UI

### Desain Visual
- **Font:** Playfair Display (serif) untuk judul, System Sans untuk body
- **Warna:** Warm monochrome palette dengan accent hijau (sukses), oranye (warning), merah (danger)
- **Icons:** Phosphor Icons (konsisten stroke width)
- **Layout:** Fixed sidebar + content area

### Interaksi
- **Hover states:** Semua tombol dan kartu punya efek hover
- **Transisi:** 150-200ms ease untuk semua elemen interaktif
- **Focus states:** Ring shadow pada input fields saat focus
- **Empty states:** Ikon + deskripsi untuk keranjang kosong, pencarian nihil
- **Loading states:** Spinner pada tombol "Bayar & Simpan" saat memproses
- **Error alerts:** Inline validation dengan pesan yang jelas

### Responsive
- Sidebar collapsible di mobile
- Grid layout menyesuaikan layar
- Form fields full-width di mobile

---

*Dokumen ini untuk keperluan pemahaman alur aplikasi Toko Sinar Laris.*
*Terakhir diperbarui: 28 Juni 2026*
