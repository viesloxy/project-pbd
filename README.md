<div align="center">

# Sistem Manajemen Depot

Aplikasi web berbasis Laravel untuk mengelola operasional depot secara menyeluruh, mencakup manajemen data master, transaksi pengadaan barang dari vendor, penerimaan barang, penjualan kepada pelanggan, hingga penecatatan kartu stok sebagai bahan laporan.

Proyek ini dibangun untuk memenuhi tugas mata kuliah Pemrograman Basis Data, sekaligus sebagai portofolio pribadi yang mendemonstrasikan penerapan relasi database, transaksi, view, function, dan stored procedure di MySQL melalui framework Laravel.

<p align="center">
  <img src="docs/screenshots/dashboard.jpeg" alt="Dashboard" width="49%">
  <img src="docs/screenshots/auth/login.jpeg" alt="Login" width="49%">
</p>

</div>

---

## Daftar Isi

1. [Tentang Proyek](#tentang-proyek)
2. [Fitur Utama](#fitur-utama)
3. [Tech Stack](#tech-stack)
4. [Struktur Database](#struktur-database)
5. [Alur Bisnis](#alur-bisnis)
6. [Instalasi](#instalasi)
7. [Penggunaan](#penggunaan)
8. [Struktur Folder](#struktur-folder)
9. [Screenshots](#screenshots)
10. [Catatan Pengembangan](#catatan-pengembangan)
11. [Lisensi](#lisensi)

---

## Tentang Proyek

Sistem Manajemen Depot adalah aplikasi berbasis web yang membantu pemilik depot dalam mengelola:

- **Data master** seperti pengguna, peran, satuan, vendor, barang, dan margin penjualan.
- **Transaksi pengadaan** (Purchase Order) yang ditujukan ke vendor.
- **Penerimaan barang** dari vendor secara bertahap (parsial atau penuh).
- **Penjualan** kepada pelanggan dengan perhitungan PPN otomatis.
- **Kartu stok** yang mencatat keluar masuknya barang dari setiap transaksi.

Aplikasi ini menggunakan arsitektur MVC dari Laravel dan memanfaatkan fitur MySQL seperti **view**, **function**, dan **trigger** untuk menjaga konsistensi data, terutama pada saat perhitungan harga jual dan stok barang secara real time.

---

## Fitur Utama

### Manajemen Master

- **Role** : mengelola peran pengguna (contoh: Super Admin, Admin).
- **User** : mengelola akun pengguna yang dapat mengakses sistem.
- **Vendor** : mengelola data pemasok barang, termasuk jenis badan hukum (PT, CV, UD).
- **Satuan** : mengelola satuan barang (pcs, kg, liter, dan sebagainya).
- **Barang** : mengelola produk yang dijual, termasuk status aktif atau nonaktif.
- **Margin Penjualan** : mengelola persentase keuntungan yang berlaku aktif saat transaksi penjualan.

### Transaksi

- **Pengadaan (PO)** : membuat purchase order ke vendor. Mendukung status draft dan submit. Disertai perhitungan PPN 10 persen.
- **Penerimaan** : mencatat barang yang datang dari vendor. Mendukung penerimaan parsial (beberapa kali datang untuk satu PO) dan otomatis mengubah status PO menjadi Processing atau Complete.
- **Penjualan** : transaksi penjualan ke pelanggan. Harga jual dihitung otomatis menggunakan function `fn_harga_jual` dengan mempertimbangkan margin aktif dan PPN 10 persen. Validasi stok dilakukan saat transaksi untuk mencegah penjualan melebihi stok.

### Laporan

- **Kartu Stok** : melihat histori keluar masuk barang per produk. Tersedia filter pencarian berdasarkan nama barang.

### Fitur Tambahan

- Autentikasi session berbasis Laravel.
- Toggle status barang langsung dari tabel (switch aktif atau nonaktif).
- Format rupiah dan tanggal lokal Indonesia.
- Konfirmasi dialog sebelum aksi destruktif (hapus, batal).

---

## Tech Stack

| Komponen | Teknologi |
|----------|-----------|
| Bahasa pemrograman | PHP 8.5 |
| Framework | Laravel 12 |
| Database | MySQL |
| Database features | View, Function, Stored Procedure, Trigger |
| Frontend | Blade Template, Bootstrap 5, Font Awesome |
| Data tables | Yajra DataTables (server side processing) |
| Version control | Git |

---

## Struktur Database

Aplikasi ini mengandalkan struktur database yang sudah disiapkan di MySQL. Berikut tabel dan objek database yang digunakan.

### Tabel Utama

| Tabel | Deskripsi |
|-------|-----------|
| `role` | Menyimpan peran pengguna |
| `user` | Menyimpan akun pengguna sistem |
| `vendor` | Menyimpan data pemasok |
| `satuan` | Menyimpan satuan barang |
| `barang` | Menyimpan data produk |
| `margin_penjualan` | Menyimpan konfigurasi margin keuntungan |
| `pengadaan` | Menyimpan transaksi purchase order |
| `detail_pengadaan` | Menyimpan detail barang per PO |
| `penerimaan` | Menyimpan transaksi penerimaan barang |
| `detail_penerimaan` | Menyimpan detail barang per penerimaan |
| `penjualan` | Menyimpan transaksi penjualan |
| `detail_penjualan` | Menyimpan detail barang per penjualan |
| `kartu_stok` | Menyimpan histori keluar masuk barang |

### View

View digunakan untuk menyederhanakan query yang sering dipakai, terutama untuk laporan dan tampilan tabel di halaman admin.

| View | Deskripsi |
|------|-----------|
| `barang_vu` | Menampilkan data barang lengkap dengan satuan dan stok terkini |
| `vendor_vu` | Menampilkan data vendor dengan format badan hukum |
| `satuan_vu` | Menampilkan data satuan dengan filter aktif |
| `pengadaan_vu` | Menampilkan ringkasan PO |
| `penerimaan_vu` | Menampilkan ringkasan penerimaan |
| `penjualan_vu` | Menampilkan ringkasan penjualan |
| `kartu_stok_vu` | Menampilkan histori kartu stok dengan format tanggal |
| `pengadaan_barang_vu` | Menampilkan detail barang per PO |
| `pengadaan_penerimaan_barang_vu` | Menampilkan detail barang per penerimaan |

### Function

Function digunakan untuk perhitungan yang dilakukan secara konsisten di sisi database.

| Function | Deskripsi |
|----------|-----------|
| `fn_harga_jual(idbarang)` | Menghitung harga jual akhir berdasarkan harga pokok dan margin aktif |
| `fn_stok_barang(idbarang)` | Mengambil stok terkini suatu barang dari tabel kartu_stok |

> Catatan: definisi view dan function berada di database MySQL (tidak termasuk dalam repository ini). Repository ini berisi kode aplikasi Laravel yang mengonsumsi objek database tersebut.

---

## Alur Bisnis

Secara ringkas, alur operasional depot adalah sebagai berikut.

```
1. Admin mengelola data master
   (user, vendor, satuan, barang, margin)

2. Admin membuat Pengadaan (PO) ke vendor
   Status: Draft
        |
        v
   Admin submit PO
   Status: Submitted
        |
        v
3. Barang datang sebagian atau seluruhnya
   Admin catat di Penerimaan
   Status PO otomatis: Processing (sebagian)
                       atau Complete (seluruhnya)
        |
        v
4. Setiap penerimaan akan menambah stok
   dan tercatat di Kartu Stok

5. Pelanggan membeli barang
   Admin catat di Penjualan
   - Harga dihitung otomatis (harga + margin)
   - PPN 10 persen ditambahkan
   - Stok berkurang dan tercatat di Kartu Stok
```

### Status Pengadaan

| Kode | Arti |
|------|------|
| D | Draft, belum dikirim ke vendor |
| S | Submitted, sudah dikirim ke vendor |
| P | Processing, barang datang sebagian |
| C | Complete, barang sudah diterima seluruhnya |

### Status Penerimaan

| Kode | Arti |
|------|------|
| C | Closed atau selesai diproses |

---

## Instalasi

### Prasyarat

- PHP 8.2 atau lebih baru
- Composer
- MySQL atau MariaDB
- Git

### Langkah-langkah

1. Clone repository

```bash
git clone https://github.com/viesloxy/sistem-manajemen-depot-pbd.git
cd sistem-manajemen-depot-pbd
```

2. Install dependency

```bash
composer install
```

3. Salin file environment

```bash
cp .env.example .env
```

4. Generate application key

```bash
php artisan key:generate
```

5. Konfigurasi database di file `.env`

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=depot_pbd
DB_USERNAME=root
DB_PASSWORD=
```

6. Import struktur dan data database MySQL yang sudah disiapkan (view, function, tabel, dan data awal).

7. Jalankan migration tambahan Laravel jika ada

```bash
php artisan migrate
```

8. Jalankan server lokal

```bash
php artisan serve
```

9. Buka browser dan akses `http://127.0.0.1:8000`

---

## Penggunaan

### Akun Default

Setelah database diimport, gunakan akun bawaan berikut untuk masuk.

| Username | Password | Role |
|----------|----------|------|
| superadmin1 | super123 | Super Admin |

### Langkah Penggunaan Umum

1. Masuk ke sistem melalui halaman login.
2. Atur data master terlebih dahulu (vendor, satuan, barang, margin).
3. Buat purchase order ke vendor di menu Pengadaan.
4. Submit PO, lalu catat penerimaan ketika barang datang.
5. Lakukan transaksi penjualan kepada pelanggan.
6. Pantau keluar masuk barang di menu Kartu Stok.

---

## Struktur Folder

Berikut struktur folder utama yang relevan untuk dipahami.

```
sistem-manajemen-depot-pbd/
├── app/
│   ├── Http/Controllers/   # Controller untuk setiap modul
│   └── Models/             # Model Eloquent + ViewModel (Vu)
├── database/
│   └── migrations/         # Migration Laravel
├── docs/                   # Dokumentasi proyek (lihat folder ini)
├── resources/
│   └── views/              # Blade template (auth, master, transaksi)
├── routes/
│   └── web.php             # Definisi seluruh route
└── ...
```

### Daftar Controller

| Controller | Modul |
|------------|-------|
| `AuthController` | Autentikasi login dan logout |
| `DashboardController` | Halaman utama setelah login |
| `RoleController` | CRUD Role |
| `UserController` | CRUD User |
| `VendorController` | CRUD Vendor |
| `SatuanController` | CRUD Satuan |
| `BarangController` | CRUD Barang + toggle status |
| `MarginPenjualanController` | CRUD Margin Penjualan |
| `PengadaanController` | Transaksi PO |
| `PenerimaanController` | Transaksi Penerimaan |
| `PenjualanController` | Transaksi Penjualan |
| `KartuStokController` | Laporan Kartu Stok |

---

## Screenshots

Semua screenshot tersimpan di folder [`docs/screenshots/`](docs/screenshots/).

### Halaman Login dan Dashboard

| Login | Dashboard |
|-------|-----------|
| ![Login](docs/screenshots/auth/login.jpeg) | ![Dashboard](docs/screenshots/dashboard.jpeg) |

### Manajemen Master

| Halaman | Screenshot |
|---------|------------|
| User | ![User](docs/screenshots/master/user.jpeg) |
| Role | ![Role](docs/screenshots/master/role.jpeg) |
| Vendor | ![Vendor](docs/screenshots/master/vendor.jpeg) |
| Satuan | ![Satuan](docs/screenshots/master/satuan.jpeg) |
| Barang | ![Barang](docs/screenshots/master/barang.jpeg) |
| Margin Penjualan | ![Margin](docs/screenshots/master/margin.jpeg) |

### Transaksi

| Halaman | Screenshot |
|---------|------------|
| List Pengadaan | ![Pengadaan](docs/screenshots/transaksi/pengadaan-list.jpeg) |
| Form Pengadaan | ![Pengadaan Create](docs/screenshots/transaksi/pengadaan-create.jpeg) |
| Detail Pengadaan | ![Pengadaan Detail](docs/screenshots/transaksi/pengadaan-detail.jpeg) |
| List Penerimaan | ![Penerimaan](docs/screenshots/transaksi/penerimaan-list.jpeg) |
| Form Penerimaan | ![Penerimaan Create](docs/screenshots/transaksi/penerimaan-create.jpeg) |
| List Penjualan | ![Penjualan](docs/screenshots/transaksi/penjualan-list.jpeg) |
| Form Penjualan | ![Penjualan Create](docs/screenshots/transaksi/penjualan-create.jpeg) |
| Detail Penjualan | ![Penjualan Detail](docs/screenshots/transaksi/penjualan-detail.jpeg) |

### Laporan

| Halaman | Screenshot |
|---------|------------|
| Kartu Stok | ![Kartu Stok](docs/screenshots/laporan/kartu-stok.jpeg) |

---

## Catatan Pengembangan

Proyek ini dibuat dengan fokus pada penerapan konsep basis data yang taught di mata kuliah Pemrograman Basis Data. Beberapa hal yang menjadi catatan:

- View dan function MySQL digunakan untuk sentralisasi logika perhitungan (harga jual dan stok) di sisi database, sehingga tidak terjadi duplikasi logika di aplikasi.
- Transaksi pada controller dibungkus dengan `DB::beginTransaction()` untuk menjaga konsistensi data, terutama pada modul penjualan dan penerimaan.
- Autentikasi menggunakan session bawaan Laravel. Password pada database disimpan plain untuk keperluan pembelajaran (tidak untuk produksi).
- UI dibangun dengan Bootstrap 5 dan DataTables untuk menampilkan data dengan pencarian, sorting, dan pagination server side.

### Yang Bisa Dikembangkan

- Penambahan validasi frontend menggunakan JavaScript.
- Hashing password menggunakan `bcrypt` atau `Hash::make()`.
- Pembuatan laporan PDF untuk setiap transaksi.
- Penambahan dashboard chart untuk visualisasi penjualan.

---

## Lisensi

Proyek ini dibuat untuk keperluan tugas kuliah dan portofolio pribadi.

---

<div align="center">

Dibangun dengan Laravel dan MySQL.

</div>