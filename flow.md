# Alur & Fitur Aplikasi Toko Sinar Laris

> **Sistem Informasi Penjualan dan Stok Barang**
> Versi 1.0 — Juni 2026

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
- Cetak nota penjualan dalam format PDF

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
┌─────────────┐     ┌──────────────┐     ┌─────────────┐
│  Buka App   │ ──▶ │  Form Login  │ ──▶ │  Dashboard  │
│             │     │  Username +  │     │  (Admin)    │
│             │     │  Password    │     │             │
└─────────────┘     └──────────────┘     └─────────────┘
                          │
                          │ Login gagal
                          ▼
                    ┌──────────────┐
                    │  Pesan Error │
                    │  "Username   │
                    │  atau sandi  │
                    │  salah"      │
                    └──────────────┘
```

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
- **Foto Barang** — upload foto produk (opsional)

**Kode SKU** di-generate otomatis: `BRG-YYYYMMDD-NNNN`

---

## 6. Manajemen Kategori

```
┌──────────────────────────────────────────────────────────────┐
│  Daftar Kategori                        [+ Tambah Kategori] │
├─────┬──────────────────┬──────────────────────┬─────────────┤
│  #  │ Nama Kategori    │ Deskripsi            │ Aksi        │
├─────┼──────────────────┼──────────────────────┼─────────────┤
│  1  │ Sembako         │ Beras, gula, minyak  │ ✏️  🗑️      │
│  2  │ Minuman         │ Teh, kopi, susu      │ ✏️  🗑️      │
│  3  │ Snack           │ Keripik, biskuit      │ ✏️  🗑️      │
│  4  │ Bumbu Dapur     │ Garam, merica, dll   │ ✏️  🗑️      │
│  5  │ Kebersihan      │ Sabun, sampo         │ ✏️  🗑️      │
└─────┴──────────────────┴──────────────────────┴─────────────┘
```

**Fitur:**
- Tambah kategori baru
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
│  Supplier    [▾ PT Sembako Jaya        ]                    │
│  Tanggal     [📅 28/06/2026            ]                    │
├──────────────────────────────────────────────────────────────┤
│  Barang          │ Jumlah │ Harga Beli  │ Subtotal          │
├──────────────────┼────────┼─────────────┼───────────────────┤
│ [▾ Beras Premium]│ [20  ] │ [Rp 12.000]│ Rp 240.000       │
│ [▾ Gula Pasir  ] │ [15  ] │ [Rp 9.000 ]│ Rp 135.000       │
│ [+ Tambah Item]                                           │
├──────────────────────────────────────────────────────────────┤
│                        Total: Rp 375.000                    │
│  Keterangan [Nomor surat jalan: SJ-001           ]          │
├──────────────────────────────────────────────────────────────┤
│  [💾 Simpan]  [↩ Batal]                                     │
└──────────────────────────────────────────────────────────────┘
```

**Yang terjadi saat menyimpan:**
1. Data penerimaan tersimpan (header + detail)
2. **Stok barang otomatis bertambah** sesuai jumlah yang diterima
3. **Mutasi stok tercatat** sebagai log "barang masuk"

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
│                                     │  Uang Diterima  [100.000]   │
│                                     │  Kembalian        Rp 6.000   │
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

### 9.4 Yang Terjadi Saat "Bayar & Simpan"

1. ✅ Data transaksi tersimpan (no transaksi, total, bayar, kembalian)
2. ✅ Detail item tersimpan (nama, harga, jumlah per item)
3. ✅ **Stok barang berkurang** otomatis
4. ✅ **Mutasi stok tercatat** sebagai log "keluar"
5. ✅ Muncul popup sukses dengan pilihan cetak nota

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

---

## 11. Cetak Nota Penjualan

Setelah transaksi berhasil, Anda bisa cetak nota dalam format PDF.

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

| Halaman | URL |
|---------|-----|
| Dashboard | `/` |
| Barang | `/barang` |
| Kategori | `/kategori` |
| Supplier | `/supplier` |
| Barang Masuk | `/barang-masuk` |
| Transaksi (POS) | `/transaksi/pos` |
| Riwayat Transaksi | `/transaksi` |
| Mutasi Stok | `/stok/mutasi` |

---

*Dokumen ini untuk keperluan pemahaman alur aplikasi Toko Sinar Laris.*
