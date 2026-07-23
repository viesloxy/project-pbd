# Dokumentasi Sistem Manajemen Depot

Folder ini berisi dokumentasi lengkap proyek Sistem Manajemen Depot.

## Daftar Dokumen

| File | Deskripsi |
|------|-----------|
| [`arsitektur.md`](./arsitektur.md) | Arsitektur aplikasi, pola MVC, alur request, lapisan kode |
| [`alur-bisnis.md`](./alur-bisnis.md) | Use case, alur bisnis, dan aturan bisnis setiap modul |
| [`database.md`](./database.md) | Skema database, tabel, relasi, view, dan function |
| [`CARA-AMBIL-SCREENSHOT.md`](./CARA-AMBIL-SCREENSHOT.md) | Panduan mengambil screenshot untuk dokumentasi |
| [`screenshots/`](./screenshots/) | Folder berisi seluruh screenshot aplikasi |

## Ringkasan Modul

### Master

Pengelolaan data dasar yang menjadi fondasi transaksi.

- Role dan User
- Vendor (pemasok)
- Satuan barang
- Barang (produk)
- Margin Penjualan

### Transaksi

Pencatatan aktivitas operasional depot.

- Pengadaan (Purchase Order ke vendor)
- Penerimaan barang (parsial atau penuh)
- Penjualan ke pelanggan

### Laporan

- Kartu Stok (histori keluar masuk barang)

## Struktur Folder

```
docs/
├── README.md (file ini)
├── arsitektur.md
├── alur-bisnis.md
├── database.md
├── CARA-AMBIL-SCREENSHOT.md
└── screenshots/
    ├── auth/
    │   └── login.jpeg
    ├── master/
    │   ├── user.jpeg
    │   ├── role.jpeg
    │   ├── vendor.jpeg
    │   ├── satuan.jpeg
    │   ├── barang.jpeg
    │   └── margin.jpeg
    ├── transaksi/
    │   ├── pengadaan-list.jpeg
    │   ├── pengadaan-create.jpeg
    │   ├── pengadaan-detail.jpeg
    │   ├── penerimaan-list.jpeg
    │   ├── penerimaan-create.jpeg
    │   ├── penjualan-list.jpeg
    │   ├── penjualan-create.jpeg
    │   └── penjualan-detail.jpeg
    ├── laporan/
    │   └── kartu-stok.jpeg
    ├── dashboard.jpeg
    └── README.md
```