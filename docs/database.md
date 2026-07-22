# Dokumentasi Database

Dokumen ini menjelaskan struktur tabel, relasi, view, dan function yang digunakan dalam Sistem Manajemen Depot.

## Entity Relationship Overview

Berikut tabel utama dan relasi antar tabel.

```
role 1 ----- n user
vendor 1 ----- n pengadaan
pengadaan 1 ----- n detail_pengadaan
pengadaan 1 ----- n penerimaan
penerimaan 1 ----- n detail_penerimaan
barang 1 ----- n detail_pengadaan
barang 1 ----- n detail_penerimaan
barang 1 ----- n detail_penjualan
barang 1 ----- n kartu_stok
satuan 1 ----- n barang
margin_penjualan 1 ----- n penjualan
user 1 ----- n pengadaan
user 1 ----- n penerimaan
user 1 ----- n penjualan
user 1 ----- n margin_penjualan
penjualan 1 ----- n detail_penjualan
```

## Deskripsi Tabel

### role

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| idrole | INT (PK, AUTO_INCREMENT) | Primary key |
| nama_role | VARCHAR(100) | Nama peran |

### user

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| iduser | INT (PK, AUTO_INCREMENT) | Primary key |
| username | VARCHAR(50) | Username untuk login |
| password | VARCHAR(255) | Password (plain untuk pembelajaran) |
| idrole | INT (FK ke role) | Role pengguna |
| remember_token | VARCHAR(100) | Token remember me |

### vendor

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| idvendor | INT (PK, AUTO_INCREMENT) | Primary key |
| nama_vendor | VARCHAR(100) | Nama vendor |
| badan_hukum | CHAR(1) | P=PT, C=CV, T=UD/Toko |
| status | CHAR(1) | A=Aktif, N=Nonaktif |

### satuan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| idsatuan | INT (PK, AUTO_INCREMENT) | Primary key |
| nama_satuan | VARCHAR(45) | Nama satuan |
| status | TINYINT | 1=Aktif, 0=Nonaktif |

### barang

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| idbarang | INT (PK, AUTO_INCREMENT) | Primary key |
| jenis | CHAR(1) | D=Dijual, L=Lainnya |
| nama | VARCHAR(45) | Nama barang |
| idsatuan | INT (FK ke satuan) | Satuan barang |
| status | TINYINT | 1=Aktif, 0=Nonaktif |
| harga | INT | Harga pokok |

### margin_penjualan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| idmargin_penjualan | INT (PK) | Primary key |
| persen | DECIMAL(5,2) | Persentase margin |
| status | TINYINT | 1=Aktif, 0=Nonaktif |
| iduser | INT (FK ke user) | User yang membuat |
| created_at | DATETIME | Waktu dibuat |

### pengadaan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| idpengadaan | INT (PK) | Primary key |
| timestamp | DATETIME | Tanggal dan jam PO |
| iduser | INT (FK ke user) | User pembuat |
| vendor_idvendor | INT (FK ke vendor) | Vendor tujuan |
| status | CHAR(1) | D=Draft, S=Submitted, P=Processing, C=Complete |
| subtotal_nilai | INT | Subtotal sebelum PPN |
| ppn | INT | Nilai PPN 10 persen |
| total_nilai | INT | Total akhir |

### detail_pengadaan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| iddetail_pengadaan | INT (PK) | Primary key |
| idpengadaan | INT (FK) | Header PO |
| idbarang | INT (FK ke barang) | Barang yang dipesan |
| jumlah | INT | Jumlah pesan |
| harga_satuan | INT | Harga satuan pesan |
| sub_total | INT | Jumlah x harga satuan |

### penerimaan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| idpenerimaan | INT (PK) | Primary key |
| idpengadaan | INT (FK) | PO terkait |
| tanggal_terima | DATETIME | Tanggal terima |
| iduser | INT (FK ke user) | User yang menerima |
| status | CHAR(1) | C=Closed |

### detail_penerimaan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| iddetail_penerimaan | INT (PK) | Primary key |
| idpenerimaan | INT (FK) | Header penerimaan |
| idbarang | INT (FK ke barang) | Barang yang diterima |
| jumlah_terima | INT | Jumlah barang datang |
| harga_satuan_terima | INT | Harga satuan saat terima |
| sub_total_terima | INT | Jumlah x harga satuan |

### penjualan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| idpenjualan | INT (PK) | Primary key |
| timestamp | DATETIME | Waktu transaksi |
| iduser | INT (FK ke user) | Kasir/admin |
| idmargin_penjualan | INT (FK) | Margin yang digunakan |
| subtotal_nilai | INT | Subtotal sebelum PPN |
| ppn | INT | PPN 10 persen |
| total_nilai | INT | Total akhir |

### detail_penjualan

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| iddetail_penjualan | INT (PK) | Primary key |
| penjualan_idpenjualan | INT (FK) | Header penjualan |
| idbarang | INT (FK ke barang) | Barang yang dijual |
| jumlah | INT | Jumlah beli |
| harga_satuan | INT | Harga jual satuan |
| subtotal | INT | Jumlah x harga satuan |

### kartu_stok

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| idkartu_stok | INT (PK) | Primary key |
| jenis_transaksi | CHAR(1) | M=Masuk, K=Keluar |
| masuk | INT | Jumlah masuk (jenis M) |
| keluar | INT | Jumlah keluar (jenis K) |
| stok | INT | Sisa stok setelah transaksi |
| idtransaksi | INT | ID transaksi sumber |
| idbarang | INT (FK ke barang) | Barang terkait |

## View Database

View yang digunakan oleh aplikasi:

| View | Basis Tabel | Tujuan |
|------|-------------|--------|
| `barang_vu` | barang + satuan + kartu_stok | Data barang dengan satuan dan stok |
| `vendor_vu` | vendor | Data vendor dengan format badan hukum |
| `satuan_vu` | satuan | Data satuan |
| `pengadaan_vu` / `daftar_pengadaan_vu` | pengadaan + user + vendor | List PO |
| `penerimaan_vu` / `daftar_penerimaan_vu` | penerimaan + pengadaan + user | List penerimaan |
| `penjualan_vu` / `daftar_penjualan_vu` | penjualan + user + margin | List penjualan |
| `kartu_stok_vu` | kartu_stok + barang | Histori kartu stok |
| `pengadaan_barang_vu` | detail_pengadaan + barang + satuan | Detail barang per PO |
| `pengadaan_penerimaan_barang_vu` | detail_penerimaan + barang + satuan | Detail barang per penerimaan |

## Function Database

Function yang digunakan oleh aplikasi:

### `fn_harga_jual(idbarang INT)`

Mengembalikan harga jual akhir suatu barang dengan memperhitungkan margin penjualan yang sedang aktif.

```sql
SELECT fn_harga_jual(1);
```

Logika umum:

```
harga_jual = harga_pokok + (harga_pokok * margin_persen / 100)
```

### `fn_stok_barang(idbarang INT)`

Mengembalikan sisa stok terkini suatu barang dari tabel `kartu_stok`.

```sql
SELECT fn_stok_barang(1);
```

Logika umum:

```
stok = SELECT stok FROM kartu_stok 
      WHERE idbarang = ? 
      ORDER BY idkartu_stok DESC LIMIT 1
```

## Catatan

- File SQL untuk membuat tabel, view, dan function tidak disertakan dalam repository ini. Struktur database disiapkan terpisah di MySQL server.
- Kolom `remember_token` ditambahkan melalui Laravel migration untuk mendukung fitur remember me pada autentikasi.