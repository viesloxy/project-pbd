# Panduan Pengambilan Screenshot

Panduan singkat untuk mengambil screenshot aplikasi yang akan digunakan di README dan dokumentasi GitHub.

## Spesifikasi Gambar

- **Format** : PNG
- **Ukuran** : minimal 1280 x 800 pixel
- **Mode warna** : bebas (disarankan default browser)

## Cara Pengambilan

### Cara 1 : Snipping Tool Windows

1. Buka halaman yang ingin di screenshot.
2. Tekan `Win + Shift + S`.
3. Pilih area矩形 (rectangular snip).
4. Drag sesuai area yang diinginkan.
5. Simpan dengan nama file sesuai daftar di bawah.

### Cara 2 : Lightshot (Disarankan)

1. Install [Lightshot](https://app.prntscr.com/en/index.html) (gratis).
2. Tekan `Print Screen` atau klik iconnya.
3. Pilih area yang diinginkan.
4. Klik Save dan beri nama sesuai daftar.

### Cara 3 : Browser DevTools

1. Tekan `F12` untuk membuka DevTools.
2. Klik icon device toolbar (atau tekan `Ctrl + Shift + M`).
3. Pilih resolusi 1280 x 800.
4. Screenshot pakai ekstensi atau DevTools built-in screenshot.

## Daftar Screenshot

Letakkan screenshot di folder `docs/screenshots/` dengan struktur sesuai tabel di bawah.

### Folder `docs/screenshots/auth/`

| Nama File | Halaman | URL |
|-----------|---------|-----|
| `login.jpeg` | Halaman Login | `http://127.0.0.1:8000/login` |

### File di `docs/screenshots/`

| Nama File | Halaman | URL |
|-----------|---------|-----|
| `dashboard.jpeg` | Dashboard | `http://127.0.0.1:8000/dashboard` |

### Folder `docs/screenshots/master/`

| Nama File | Halaman | URL |
|-----------|---------|-----|
| `user.jpeg` | Manajemen User | `http://127.0.0.1:8000/master/user` |
| `role.jpeg` | Manajemen Role | `http://127.0.0.1:8000/master/role` |
| `vendor.jpeg` | Manajemen Vendor | `http://127.0.0.1:8000/master/vendor` |
| `satuan.jpeg` | Manajemen Satuan | `http://127.0.0.1:8000/master/satuan` |
| `barang.jpeg` | Manajemen Barang | `http://127.0.0.1:8000/master/barang` |
| `margin.jpeg` | Margin Penjualan | `http://127.0.0.1:8000/master/margin` |

### Folder `docs/screenshots/transaksi/`

| Nama File | Halaman | URL |
|-----------|---------|-----|
| `pengadaan-list.jpeg` | Daftar Pengadaan | `http://127.0.0.1:8000/transaksi/pengadaan` |
| `pengadaan-create.jpeg` | Form Buat PO | `/transaksi/pengadaan/create` |
| `pengadaan-detail.jpeg` | Detail PO | Klik salah satu PO dari daftar |
| `penerimaan-list.jpeg` | Daftar Penerimaan | `http://127.0.0.1:8000/transaksi/penerimaan` |
| `penerimaan-create.jpeg` | Form Penerimaan | `/transaksi/penerimaan/create` |
| `penjualan-list.jpeg` | Daftar Penjualan | `http://127.0.0.1:8000/transaksi/penjualan` |
| `penjualan-create.jpeg` | Form Penjualan | `/transaksi/penjualan/create` |
| `penjualan-detail.jpeg` | Detail Penjualan | Klik salah satu transaksi dari daftar |

### Folder `docs/screenshots/laporan/`

| Nama File | Halaman | URL |
|-----------|---------|-----|
| `kartu-stok.jpeg` | Kartu Stok | `http://127.0.0.1:8000/transaksi/kartu-stok` |

## Tips Supaya Hasil Bagus

- Tutup popup atau notifikasi yang mengganggu sebelum screenshot.
- Pastikan browser dalam mode fullscreen atau window yang cukup besar.
- Isi data dummy secukupnya agar tabel tidak kosong (paling tidak 5 baris).
- Untuk form create, pastikan ada barang atau vendor yang sudah tersedia di dropdown.
- Hindari menunjukkan informasi sensitif (username asli, password) di screenshot.
- Jika ada alert atau modal terbuka, tutup dulu sebelum screenshot.

## Setelah Semua Gambar Diambil

1. Pastikan semua file tersimpan di path yang sesuai dengan tabel di atas.
2. Buka file `README.md` di repository untuk memastikan preview gambar sudah benar.
3. Commit dan push perubahan ke GitHub.