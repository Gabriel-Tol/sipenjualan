# PRD — Sistem Informasi Penjualan dan Stok Barang Toko Sembako Sinar Laris

> **Versi:** 1.0  
> **Tanggal:** Juni 2026  
> **Disusun oleh:** Kelompok ADPL — Universitas Bina Sarana Informatika Pontianak  
> **Framework:** CodeIgniter 4 · Template: Lumino Bootstrap · Database: MySQL 8

---

## 1. Overview

Aplikasi ini adalah platform **Sistem Informasi Penjualan dan Stok Barang Toko Sembako Sinar Laris** berbasis web yang dirancang khusus untuk Admin dan Pemilik Toko dalam mengelola seluruh kegiatan operasional penjualan dan persediaan barang secara digital dan terpusat. Sistem ini menggantikan proses manual yang selama ini menggunakan buku catatan, lembar kerja sederhana, dan kalkulator dalam pencatatan transaksi sehari-hari.

**Masalah yang diselesaikan:**

- Saat ini pencatatan transaksi penjualan masih dilakukan secara manual menggunakan buku catatan, sehingga rentan terjadi kesalahan penghitungan dan duplikasi data.
- Pengelolaan stok barang belum terkomputerisasi sehingga sering terjadi ketidaksesuaian antara jumlah stok yang tercatat dengan stok fisik yang tersedia, mengakibatkan *overstock* maupun *out-of-stock* tanpa peringatan dini.
- Proses pencarian data barang dan riwayat transaksi membutuhkan waktu lama karena data tersebar di berbagai arsip fisik.
- Pembuatan laporan penjualan harian maupun bulanan dilakukan secara manual sehingga memerlukan waktu yang tidak efisien dan rawan kesalahan rekap.
- Tidak ada sistem yang dapat memberikan informasi real-time mengenai kondisi persediaan barang untuk mendukung pengambilan keputusan pengadaan oleh pemilik toko.

**Tujuan Utama:**

Sistem ini memungkinkan Admin untuk mencatat transaksi penjualan secara cepat melalui antarmuka kasir (POS), memantau stok barang secara real-time beserta notifikasi stok minimum, mengelola data barang dan supplier, serta menghasilkan laporan otomatis dalam format PDF — sementara Pemilik Toko dapat memantau performa usaha melalui dashboard ringkasan dan laporan yang komprehensif — semua dalam satu antarmuka dashboard yang bersih menggunakan template **Lumino Bootstrap**.

---

## 2. Requirements

- **Sistem Login & Otorisasi:** Sistem harus mampu mengautentikasi pengguna dengan username dan password melalui CodeIgniter Shield, mendukung dua role: `admin` (akses penuh) dan `pemilik` (akses baca + laporan), serta mengarahkan setiap role ke tampilan dashboard yang sesuai.
- **Manajemen Data Barang:** Sistem harus mampu menyimpan, mengubah, menghapus, dan menampilkan data barang lengkap mencakup kode SKU (auto-generate), nama, kategori, harga beli, harga jual, stok minimum, dan foto barang.
- **Manajemen Kategori Barang:** Sistem harus menyediakan pengelolaan kategori (beras, minyak, gula, tepung, minuman, dll.) sebagai referensi pengelompokan barang.
- **Manajemen Stok:** Sistem harus mampu mencatat barang masuk dari supplier secara manual, mengurangi stok otomatis setiap kali transaksi penjualan terjadi, mencatat mutasi stok (log keluar-masuk), dan menandai barang yang stoknya berada di bawah batas minimum dengan notifikasi.
- **Manajemen Supplier:** Sistem harus menyimpan data supplier (nama, alamat, nomor telepon, kontak) dan mencatat riwayat pengadaan barang per supplier.
- **Transaksi Penjualan (POS):** Sistem harus mampu memproses transaksi penjualan dengan pemilihan barang, penghitungan total harga, kembalian otomatis, dan pencatatan riwayat — serta mencetak nota penjualan dalam format PDF menggunakan DomPDF.
- **Alert Stok Minimum:** Sistem harus menampilkan notifikasi atau daftar barang yang stoknya berada di bawah batas minimum yang ditetapkan, di halaman dashboard maupun halaman stok barang.
- **Log Aktivitas:** Sistem harus merekam setiap aksi penting pengguna (tambah, ubah, hapus data; transaksi) beserta timestamp dan identitas pengguna untuk keperluan audit.
- **Laporan & Ekspor:** Sistem harus menghasilkan laporan penjualan harian dan bulanan, laporan stok barang, laporan barang masuk dan keluar dalam format PDF yang dapat dicetak.
- **Dashboard Ringkasan:** Sistem harus menampilkan ringkasan real-time di halaman utama mencakup total penjualan hari ini, jumlah transaksi, barang terlaris, dan daftar barang dengan stok kritis.
- **Antarmuka Berbasis Template Lumino Bootstrap:** Seluruh halaman harus menggunakan komponen template Lumino Bootstrap yang responsif, konsisten, dan mudah dioperasikan oleh kasir dengan kecepatan tinggi.

---

## 3. Core Features

- **Dashboard Ringkasan Real-time:** Halaman utama menampilkan empat kartu statistik (total penjualan hari ini, jumlah transaksi, total barang, barang stok kritis), grafik penjualan 7 hari terakhir, tabel barang terlaris bulan ini, dan daftar barang hampir habis dengan badge merah.

- **Manajemen Barang & Kategori:** Form CRUD lengkap untuk data barang dengan upload foto, auto-generate kode SKU berformat `BRG-YYYYMMDD-NNNN`, penetapan harga beli/jual, dan pengaturan stok minimum per item. Kategori dikelola terpisah sebagai data master.

- **Kasir / Point of Sale (POS):** Halaman transaksi penjualan yang dirancang untuk kecepatan: pencarian barang real-time via AJAX, input jumlah, kalkulasi total dan kembalian otomatis, konfirmasi bayar, dan cetak nota PDF — semua dalam satu halaman tanpa reload.

- **Manajemen Stok Barang:** Pencatatan barang masuk dari supplier, tampilan mutasi stok (log seluruh pergerakan stok), indikator visual untuk stok normal, hampir habis, dan habis, serta fitur stok opname untuk rekonsiliasi fisik vs sistem.

- **Manajemen Supplier & Pengadaan:** CRUD data supplier dan pencatatan setiap pembelian/pengadaan barang yang terhubung langsung ke penambahan stok barang terkait.

- **Laporan Otomatis (PDF):** Cetak laporan penjualan harian, laporan penjualan bulanan, laporan stok barang, laporan barang masuk, dan nota penjualan dalam format PDF menggunakan DomPDF dengan kop toko yang dapat dikustomisasi.

- **Manajemen Pengguna & Log Aktivitas:** Admin dapat mengelola akun pengguna (tambah, ubah role, nonaktifkan). Setiap aksi tercatat di tabel log beserta nama pengguna, jenis aksi, data yang diubah, dan waktu.

---

## 4. User Flow

### a. Alur Transaksi Penjualan / Kasir (Alur Utama)

1. Admin login ke sistem dan diarahkan ke halaman Dashboard.
2. Admin mengklik menu **Transaksi Penjualan** pada sidebar.
3. Sistem menampilkan halaman POS dengan kolom pencarian barang dan tabel keranjang belanja kosong.
4. Admin mengetikkan nama atau kode SKU barang pada kolom pencarian — sistem **menampilkan saran barang secara real-time via AJAX**.
5. Admin memilih barang dari hasil pencarian; sistem **menambahkan barang ke keranjang** beserta harga satuan dan stok tersedia.
6. Admin memasukkan jumlah barang yang dibeli; sistem **menghitung subtotal per item dan total keseluruhan secara otomatis**.
7. Admin mengulangi langkah 4–6 untuk setiap barang dalam transaksi.
8. Admin memasukkan nominal uang yang diterima dari pelanggan; sistem **menghitung kembalian secara otomatis**.
9. Admin mengklik tombol **"Bayar & Simpan"**; sistem **menyimpan transaksi, mengurangi stok masing-masing barang, dan men-generate nomor transaksi otomatis** berformat `TRX-YYYYMMDD-NNNN`.
10. Sistem menampilkan modal konfirmasi sukses dengan pilihan **"Cetak Nota"** atau **"Transaksi Baru"**.
11. Jika Admin memilih cetak nota, sistem **membuka nota PDF A5** via DomPDF yang siap dicetak atau disimpan.

### b. Alur Penerimaan Barang Masuk (Dari Supplier)

1. Admin mengklik menu **Stok Barang** → submenu **Barang Masuk**.
2. Sistem menampilkan formulir pengadaan barang.
3. Admin memilih nama supplier dari dropdown; sistem **auto-fill data kontak supplier**.
4. Admin memilih barang yang diterima dan memasukkan jumlah barang yang datang beserta harga beli.
5. Admin mengisi tanggal terima dan keterangan (opsional).
6. Admin mengklik **"Simpan Penerimaan"**; sistem **menambahkan jumlah stok pada tabel `barang` secara otomatis** dan mencatat mutasi ke tabel `mutasi_stok`.
7. Sistem menampilkan notifikasi sukses dan meredirect ke riwayat barang masuk.

### c. Alur Pemantauan Stok & Alert Minimum

1. Pemilik Toko atau Admin login dan melihat Dashboard.
2. Jika ada barang dengan stok ≤ nilai `stok_minimum`, sistem **menampilkan badge "Stok Kritis"** pada kartu ringkasan dan tabel peringatan di bagian bawah dashboard.
3. Admin mengklik **"Lihat Semua Stok Kritis"** untuk diarahkan ke halaman Stok Barang dengan filter stok kritis aktif.
4. Admin dapat langsung mengklik **"Tambah Stok"** pada baris barang tersebut untuk membuat record barang masuk baru.

### d. Alur Pembuatan Laporan Penjualan (Pemilik Toko)

1. Pemilik Toko login; sistem mengarahkan ke Dashboard khusus role `pemilik` (hanya tampilan baca).
2. Pemilik memilih menu **Laporan** → **Laporan Penjualan**.
3. Sistem menampilkan form filter dengan pilihan jenis laporan (harian/bulanan), rentang tanggal, dan tombol **"Tampilkan"**.
4. Admin mengisi filter dan mengklik **"Tampilkan"**; sistem **mengambil dan merangkum data transaksi** sesuai filter.
5. Sistem menampilkan tabel laporan beserta total penjualan dan grafik perbandingan.
6. Pemilik mengklik **"Cetak PDF"**; sistem **menghasilkan dokumen laporan PDF** lengkap dengan kop toko, tabel data, dan total.

---

## 5. Arsitektur Sistem

Sistem menggunakan arsitektur **MVC (Model-View-Controller)** berbasis framework **CodeIgniter 4**. Frontend menggunakan template HTML **Lumino Bootstrap** yang terintegrasi dengan view CodeIgniter menggunakan mekanisme `extend` dan `section`. Database relasional MySQL 8 menangani seluruh penyimpanan data. Autentikasi multi-role dikelola oleh **CodeIgniter Shield**. Pencetakan dokumen PDF menggunakan library **DomPDF via Composer**.

```mermaid
sequenceDiagram
    actor Admin
    participant Browser (Lumino UI)
    participant CodeIgniter Controller
    participant Model (Database)

    Admin->>Browser (Lumino UI): Login dengan username & password
    Browser (Lumino UI)->>CodeIgniter Controller: POST /auth/login
    CodeIgniter Controller->>Model (Database): Validasi kredensial via CI Shield
    Model (Database)-->>CodeIgniter Controller: Data user valid + role
    CodeIgniter Controller-->>Browser (Lumino UI): Redirect ke Dashboard sesuai role

    Admin->>Browser (Lumino UI): Cari barang di halaman POS (ketik nama/SKU)
    Browser (Lumino UI)->>CodeIgniter Controller: GET /barang/search?q=beras
    CodeIgniter Controller->>Model (Database): Query barang WHERE nama LIKE '%beras%'
    Model (Database)-->>CodeIgniter Controller: Return daftar barang + stok
    CodeIgniter Controller-->>Browser (Lumino UI): JSON response → tampil di keranjang

    Admin->>Browser (Lumino UI): Klik "Bayar & Simpan" transaksi
    Browser (Lumino UI)->>CodeIgniter Controller: POST /transaksi/store
    CodeIgniter Controller->>Model (Database): INSERT transaksi + detail + UPDATE stok barang
    Model (Database)-->>CodeIgniter Controller: Konfirmasi tersimpan + ID transaksi
    CodeIgniter Controller-->>Browser (Lumino UI): Generate nota PDF via DomPDF
```

---

## 6. Database Schema

Sistem menggunakan database relasional dengan entitas utama: `users`, `barang`, `kategori_barang`, `supplier`, `transaksi`, `detail_transaksi`, `barang_masuk`, `detail_barang_masuk`, `mutasi_stok`, dan `log_aktivitas`.

---

### 1. **`users` — Data Pengguna Sistem**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT (PK, AI) | Primary key |
| username | VARCHAR(50) | Unik, untuk login |
| email | VARCHAR(100) | Unik, email pengguna |
| password | VARCHAR(255) | Hash bcrypt via CI Shield |
| nama_lengkap | VARCHAR(100) | Nama lengkap pengguna |
| role | ENUM | `admin`, `pemilik` |
| is_active | TINYINT(1) | `1` = aktif, `0` = nonaktif |
| created_at | DATETIME | Tanggal dibuat |
| updated_at | DATETIME | Tanggal diperbarui |

---

### 2. **`kategori_barang` — Master Kategori**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT (PK, AI) | Primary key |
| nama_kategori | VARCHAR(100) | Nama kategori (Beras, Minyak, Gula, dll.) |
| deskripsi | TEXT | Keterangan kategori (opsional) |
| created_at | DATETIME | Tanggal dibuat |

---

### 3. **`barang` — Master Data Barang**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT (PK, AI) | Primary key |
| kode_sku | VARCHAR(30) | Unik, format `BRG-YYYYMMDD-NNNN` |
| nama_barang | VARCHAR(150) | Nama produk |
| kategori_id | INT (FK) | Relasi ke tabel `kategori_barang` |
| harga_beli | DECIMAL(12,2) | Harga modal dari supplier |
| harga_jual | DECIMAL(12,2) | Harga jual ke pelanggan |
| stok | INT | Jumlah stok saat ini |
| stok_minimum | INT | Batas minimum untuk alert stok |
| satuan | VARCHAR(20) | Satuan unit: kg, liter, pcs, karton |
| foto_barang | VARCHAR(255) | Path file foto di `uploads/barang/` |
| is_active | TINYINT(1) | `1` = aktif, `0` = nonaktif |
| created_at | DATETIME | Tanggal dibuat |
| updated_at | DATETIME | Tanggal diperbarui |

---

### 4. **`supplier` — Data Pemasok Barang**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT (PK, AI) | Primary key |
| nama_supplier | VARCHAR(150) | Nama perusahaan atau pemasok |
| alamat | TEXT | Alamat lengkap supplier |
| no_telepon | VARCHAR(20) | Nomor telepon kontak |
| nama_kontak | VARCHAR(100) | Nama PIC supplier |
| email | VARCHAR(100) | Email supplier (opsional) |
| created_at | DATETIME | Tanggal dibuat |

---

### 5. **`transaksi` — Header Transaksi Penjualan**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT (PK, AI) | Primary key |
| no_transaksi | VARCHAR(30) | Unik, format `TRX-YYYYMMDD-NNNN` |
| user_id | INT (FK) | Relasi ke tabel `users` (kasir) |
| tanggal_transaksi | DATETIME | Waktu transaksi |
| total_harga | DECIMAL(14,2) | Total sebelum diskon |
| diskon | DECIMAL(14,2) | Nominal diskon (default 0) |
| total_bayar | DECIMAL(14,2) | Jumlah yang harus dibayar |
| uang_diterima | DECIMAL(14,2) | Uang yang diterima dari pelanggan |
| kembalian | DECIMAL(14,2) | Kembalian otomatis |
| catatan | TEXT | Catatan tambahan transaksi |
| created_at | DATETIME | Tanggal dibuat |

---

### 6. **`detail_transaksi` — Detail Item per Transaksi**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT (PK, AI) | Primary key |
| transaksi_id | INT (FK) | Relasi ke tabel `transaksi` |
| barang_id | INT (FK) | Relasi ke tabel `barang` |
| nama_barang | VARCHAR(150) | Snapshot nama barang saat transaksi |
| harga_satuan | DECIMAL(12,2) | Snapshot harga jual saat transaksi |
| jumlah | INT | Kuantitas yang dijual |
| subtotal | DECIMAL(14,2) | harga_satuan × jumlah |

---

### 7. **`barang_masuk` — Header Penerimaan Barang dari Supplier**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT (PK, AI) | Primary key |
| no_penerimaan | VARCHAR(30) | Unik, format `BMK-YYYYMMDD-NNNN` |
| supplier_id | INT (FK) | Relasi ke tabel `supplier` |
| user_id | INT (FK) | Relasi ke tabel `users` (admin pencatat) |
| tanggal_masuk | DATE | Tanggal penerimaan barang |
| total_nilai | DECIMAL(14,2) | Total nilai pengadaan |
| keterangan | TEXT | Catatan tambahan (nomor surat jalan, dll.) |
| created_at | DATETIME | Tanggal dibuat |

---

### 8. **`detail_barang_masuk` — Detail Item Penerimaan**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT (PK, AI) | Primary key |
| barang_masuk_id | INT (FK) | Relasi ke tabel `barang_masuk` |
| barang_id | INT (FK) | Relasi ke tabel `barang` |
| jumlah | INT | Jumlah barang yang diterima |
| harga_beli | DECIMAL(12,2) | Harga beli per satuan saat pengadaan |
| subtotal | DECIMAL(14,2) | jumlah × harga_beli |

---

### 9. **`mutasi_stok` — Log Setiap Pergerakan Stok**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT (PK, AI) | Primary key |
| barang_id | INT (FK) | Relasi ke tabel `barang` |
| jenis_mutasi | ENUM | `masuk`, `keluar` |
| jumlah | INT | Kuantitas pergerakan |
| stok_sebelum | INT | Stok sebelum mutasi (snapshot) |
| stok_sesudah | INT | Stok setelah mutasi (snapshot) |
| referensi_tabel | VARCHAR(50) | Asal mutasi: `transaksi` atau `barang_masuk` |
| referensi_id | INT | ID record di tabel referensi |
| keterangan | TEXT | Keterangan tambahan |
| created_at | DATETIME | Tanggal mutasi |

---

### 10. **`log_aktivitas` — Audit Trail Pengguna**

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT (PK, AI) | Primary key |
| user_id | INT (FK) | Relasi ke tabel `users` |
| aksi | VARCHAR(100) | Deskripsi aksi: "Tambah Barang", "Hapus Transaksi", dll. |
| tabel_target | VARCHAR(50) | Nama tabel yang diubah |
| data_lama | TEXT (JSON) | Snapshot data sebelum diubah (untuk update/delete) |
| data_baru | TEXT (JSON) | Snapshot data setelah diubah |
| ip_address | VARCHAR(45) | IP pengguna |
| created_at | DATETIME | Waktu aksi dilakukan |

---

### ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    users ||--o{ transaksi : "mencatat"
    users ||--o{ barang_masuk : "mencatat"
    users ||--o{ log_aktivitas : "melakukan"

    kategori_barang ||--o{ barang : "memiliki"

    barang ||--o{ detail_transaksi : "termasuk dalam"
    barang ||--o{ detail_barang_masuk : "termasuk dalam"
    barang ||--o{ mutasi_stok : "memiliki log"

    transaksi ||--o{ detail_transaksi : "terdiri dari"
    transaksi ||--o| mutasi_stok : "memicu"

    supplier ||--o{ barang_masuk : "memasok"
    barang_masuk ||--o{ detail_barang_masuk : "terdiri dari"
    barang_masuk ||--o| mutasi_stok : "memicu"

    users {
        int id PK
        string username "Unik"
        string email "Unik"
        string password
        string nama_lengkap
        enum role
        tinyint is_active
        datetime created_at
    }

    barang {
        int id PK
        string kode_sku "Unik"
        string nama_barang
        int kategori_id FK
        decimal harga_beli
        decimal harga_jual
        int stok
        int stok_minimum
        string satuan
        string foto_barang
        datetime created_at
    }

    transaksi {
        int id PK
        string no_transaksi "Unik"
        int user_id FK
        datetime tanggal_transaksi
        decimal total_bayar
        decimal kembalian
        datetime created_at
    }

    detail_transaksi {
        int id PK
        int transaksi_id FK
        int barang_id FK
        decimal harga_satuan
        int jumlah
        decimal subtotal
    }

    supplier {
        int id PK
        string nama_supplier
        text alamat
        string no_telepon
        datetime created_at
    }

    barang_masuk {
        int id PK
        string no_penerimaan "Unik"
        int supplier_id FK
        int user_id FK
        date tanggal_masuk
        decimal total_nilai
        datetime created_at
    }

    detail_barang_masuk {
        int id PK
        int barang_masuk_id FK
        int barang_id FK
        int jumlah
        decimal harga_beli
        decimal subtotal
    }

    mutasi_stok {
        int id PK
        int barang_id FK
        enum jenis_mutasi
        int jumlah
        int stok_sebelum
        int stok_sesudah
        string referensi_tabel
        int referensi_id
        datetime created_at
    }

    log_aktivitas {
        int id PK
        int user_id FK
        string aksi
        string tabel_target
        text data_lama
        text data_baru
        datetime created_at
    }

    kategori_barang {
        int id PK
        string nama_kategori
        text deskripsi
        datetime created_at
    }
```

---

## 7. Tech Stack

| Komponen | Teknologi | Alasan |
|---|---|---|
| Framework Backend | CodeIgniter 4 (PHP 8.x) | Ringan, dokumentasi lengkap, MVC jelas, cocok untuk sistem informasi skala UMKM |
| Template / UI | Lumino Bootstrap 5 | Komponen dashboard, tabel, form, dan card sudah tersedia siap pakai tanpa custom CSS berat |
| Bahasa Pemrograman | PHP 8.1+ | Kompatibel penuh dengan CI4 dan seluruh library Composer yang digunakan |
| Database | MySQL 8 | Relasional, stabil, mendukung ENUM & DECIMAL untuk data penjualan |
| Autentikasi | CodeIgniter Shield | Built-in multi-role, session management, dan hash password aman tanpa library tambahan |
| Ekspor PDF | DomPDF ^2.0 (via Composer) | Render HTML ke PDF server-side untuk nota dan laporan tanpa dependensi eksternal |
| AJAX / Interaktivitas | jQuery + Fetch API | Pencarian barang real-time pada halaman kasir POS tanpa full-page reload |
| Grafik Dashboard | Chart.js | Grafik penjualan ringan yang berjalan di sisi klien tanpa server-side rendering |
| Web Server | Apache (XAMPP / hosting) | Standar deployment CI4, file `.htaccess` sudah dikonfigurasi oleh framework |
| Version Control | Git + GitHub | Kolaborasi antar anggota kelompok dan backup kode sumber |

---

## 8. Struktur Halaman & Mapping Template

Setiap halaman aplikasi dipetakan ke komponen template Lumino Bootstrap yang sudah tersedia:

| Halaman Aplikasi | File Lumino Referensi | Komponen Utama |
|---|---|---|
| Login | `login.html` | Card login, form email/password, tombol masuk |
| Dashboard (Admin) | `index.html` | Stat cards, Chart.js line chart, tabel barang kritis, tabel transaksi terbaru |
| Dashboard (Pemilik) | `index.html` | Stat cards read-only, grafik penjualan bulanan, laporan ringkas |
| Daftar Barang | `basic-table.html` | DataTable dengan kolom SKU, nama, stok, harga, badge stok status |
| Tambah / Edit Barang | `form-pickers.html` | Form lengkap dengan input file foto, select kategori, input angka harga |
| Detail Barang | `product-detail.html` | Foto barang, informasi lengkap, riwayat mutasi stok |
| Daftar Kategori | `basic-table.html` | Tabel sederhana CRUD kategori |
| Halaman POS / Kasir | `index.html` (custom) | Search AJAX, tabel keranjang dinamis, kalkulasi real-time, tombol bayar |
| Riwayat Transaksi | `basic-table.html` | DataTable dengan filter tanggal, badge status, tombol cetak nota |
| Detail Transaksi | `product-detail.html` | Header transaksi, tabel item, total pembayaran |
| Nota Penjualan (PDF) | `views/transaksi/nota_pdf.php` | Template DomPDF A5, kop toko, tabel barang, tanda tangan kasir |
| Daftar Supplier | `basic-table.html` | Tabel data supplier, tombol CRUD |
| Barang Masuk | `basic-table.html` | Tabel penerimaan, filter supplier & tanggal |
| Form Barang Masuk | `form-pickers.html` | Select supplier, tabel input barang dinamis (add row) |
| Stok Barang | `basic-table.html` | Tabel stok dengan badge: Aman/Kritis/Habis, filter kategori |
| Mutasi Stok | `basic-table.html` | Log riwayat keluar-masuk stok per barang |
| Laporan Penjualan | `apexcharts.html` | Filter tanggal, tabel rekap, Chart.js bar chart, tombol cetak PDF |
| Laporan Stok | `basic-table.html` | Rekap stok per kategori, ekspor PDF |
| Laporan Barang Masuk | `basic-table.html` | Rekap penerimaan per supplier & periode |
| Laporan PDF (cetakan) | `views/laporan/*_pdf.php` | Template DomPDF A4, kop toko, tabel data, tanda tangan |
| Manajemen Pengguna | `basic-table.html` | Tabel user, badge role, tombol aktif/nonaktif |
| Log Aktivitas | `basic-table.html` | Tabel audit trail, filter user & tanggal |
| 404 Not Found | `404.html` | Halaman error bawaan Lumino |
| 500 Server Error | `500.html` | Halaman error bawaan Lumino |

---

## 9. Struktur Folder CodeIgniter 4

```
app/
├── Config/
│   ├── App.php
│   ├── AuthGroups.php          ← Konfigurasi role: admin, pemilik
│   ├── Database.php
│   └── Routes.php              ← Definisi semua route + proteksi auth
│
├── Controllers/
│   ├── Auth/
│   │   └── LoginController.php ← Login, logout, redirect by role
│   ├── DashboardController.php ← Statistik real-time & data alert stok
│   ├── BarangController.php    ← CRUD barang + upload foto + search AJAX
│   ├── KategoriController.php  ← CRUD kategori barang
│   ├── SupplierController.php  ← CRUD supplier
│   ├── TransaksiController.php ← POS: store transaksi, cetak nota PDF
│   ├── BarangMasukController.php ← Penerimaan barang dari supplier
│   ├── StokController.php      ← Tampilan stok, mutasi, stok opname
│   ├── LaporanController.php   ← Generate semua laporan + ekspor PDF
│   ├── PenggunaController.php  ← Manajemen akun user (admin only)
│   └── LogAktivitasController.php ← Tampilan audit trail
│
├── Models/
│   ├── UserModel.php
│   ├── KategoriBarangModel.php
│   ├── BarangModel.php         ← generateKodeSKU(), getStokKritis()
│   ├── SupplierModel.php
│   ├── TransaksiModel.php      ← generateNoTransaksi(), getSummaryHariIni()
│   ├── DetailTransaksiModel.php
│   ├── BarangMasukModel.php    ← generateNoPenerimaan()
│   ├── DetailBarangMasukModel.php
│   ├── MutasiStokModel.php     ← catatMutasi(), getRiwayatByBarang()
│   └── LogAktivitasModel.php   ← catat(), getByUser()
│
├── Views/
│   ├── layouts/
│   │   ├── main.php            ← Layout utama (sidebar + navbar Lumino)
│   │   └── auth.php            ← Layout halaman login (tanpa sidebar)
│   ├── dashboard/
│   │   └── index.php           ← Dashboard utama dengan stat cards & chart
│   ├── barang/
│   │   ├── index.php           ← Daftar barang + DataTable
│   │   ├── create.php          ← Form tambah barang + upload foto
│   │   ├── edit.php            ← Form edit barang
│   │   └── show.php            ← Detail barang + riwayat mutasi
│   ├── kategori/
│   │   ├── index.php
│   │   └── create.php
│   ├── supplier/
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   ├── transaksi/
│   │   ├── pos.php             ← Halaman kasir POS (AJAX search, keranjang)
│   │   ├── index.php           ← Riwayat transaksi
│   │   ├── show.php            ← Detail transaksi
│   │   └── nota_pdf.php        ← Template DomPDF nota A5
│   ├── barang_masuk/
│   │   ├── index.php
│   │   ├── create.php          ← Form penerimaan + tabel item dinamis
│   │   └── show.php
│   ├── stok/
│   │   ├── index.php           ← Daftar stok + badge status + filter
│   │   └── mutasi.php          ← Log mutasi stok per barang
│   ├── laporan/
│   │   ├── penjualan.php       ← Laporan penjualan + chart
│   │   ├── stok.php            ← Laporan stok barang
│   │   ├── barang_masuk.php    ← Laporan penerimaan
│   │   ├── penjualan_pdf.php   ← Template DomPDF laporan penjualan A4
│   │   ├── stok_pdf.php        ← Template DomPDF laporan stok A4
│   │   └── barang_masuk_pdf.php ← Template DomPDF laporan barang masuk A4
│   ├── pengguna/
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   └── log_aktivitas/
│       └── index.php
│
└── Filters/
    └── RoleFilter.php          ← Cek role untuk proteksi route pemilik

public/
├── index.php
├── .htaccess
└── assets/
    ├── lumino/                 ← File CSS/JS template Lumino Bootstrap
    ├── plugins/                ← Chart.js, DataTables, jQuery
    └── uploads/
        ├── barang/             ← Foto produk barang
        └── profil/             ← Foto profil pengguna (opsional)

composer.json                   ← codeigniter4/shield, dompdf/dompdf
```

---

## 10. Rencana Pengembangan (Milestone)

| Fase | Deskripsi | Target |
|---|---|---|
| **Fase 1 — Setup Proyek** | Instalasi CodeIgniter 4, integrasi template Lumino Bootstrap, konfigurasi CodeIgniter Shield, setup database MySQL, migrasi tabel (`users`, `kategori_barang`, `barang`) | Minggu 1 |
| **Fase 2 — Auth & Master Data** | Implementasi login multi-role (admin/pemilik), CRUD kategori barang, CRUD data barang lengkap (foto, SKU auto-generate, stok minimum), halaman dashboard awal | Minggu 2 |
| **Fase 3 — Manajemen Supplier & Stok Masuk** | CRUD data supplier, modul penerimaan barang masuk (header + detail), update stok otomatis, pencatatan mutasi stok | Minggu 3 |
| **Fase 4 — Transaksi Penjualan (POS)** | Halaman kasir POS dengan search AJAX, keranjang dinamis, kalkulasi harga & kembalian otomatis, simpan transaksi + kurangi stok, generate nomor transaksi otomatis, cetak nota PDF (DomPDF) | Minggu 4–5 |
| **Fase 5 — Alert Stok & Log Aktivitas** | Notifikasi stok kritis di dashboard, halaman riwayat mutasi stok per barang, implementasi tabel `log_aktivitas` + hook otomatis di setiap controller | Minggu 6 |
| **Fase 6 — Laporan & Dashboard Final** | Laporan penjualan harian/bulanan, laporan stok barang, laporan barang masuk, ekspor PDF via DomPDF, grafik Chart.js di dashboard, tampilan role pemilik | Minggu 7 |
| **Fase 7 — Testing & Finalisasi** | Blackbox testing semua modul (login, CRUD, POS, PDF, laporan), perbaikan bug, optimasi query MySQL, penulisan dokumentasi pengguna, demo ke dosen | Minggu 8 |

---

*Dokumen ini merupakan PRD akademik untuk mata kuliah Analisis dan Perancangan Perangkat Lunak (ADPL) — Universitas Bina Sarana Informatika Pontianak, 2026.*