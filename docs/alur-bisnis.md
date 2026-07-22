# Alur Bisnis dan Use Case

Dokumen ini menjelaskan alur bisnis Sistem Manajemen Depot secara detail, beserta peran aktor yang terlibat.

## Aktor

| Aktor | Deskripsi |
|-------|-----------|
| Super Admin | Akses penuh ke seluruh menu, termasuk manajemen user dan role |
| Admin | Mengelola operasional harian (master, transaksi, laporan) |

## Use Case Utama

### UC-01 : Mengelola Data Master

**Aktor** : Super Admin, Admin

**Deskripsi** : Admin mengisi data master sebelum melakukan transaksi.

**Alur** :

1. Admin membuka menu Master.
2. Admin memilih salah satu submenu (User, Role, Vendor, Satuan, Barang, atau Margin).
3. Admin dapat melakukan Create, Read, Update, Delete pada data.
4. Khusus Barang, tersedia toggle status aktif/nonaktif langsung dari tabel.

**Aturan Bisnis** :

- Vendor dengan status nonaktif tidak muncul di dropdown saat buat PO.
- Satuan dengan status nonaktif tidak muncul di dropdown Barang.
- Barang dengan status nonaktif tidak muncul di pencarian saat Penjualan.
- Hanya boleh ada satu Margin Penjualan dengan status aktif pada satu waktu.

---

### UC-02 : Membuat Purchase Order (Pengadaan)

**Aktor** : Admin

**Deskripsi** : Admin mencatat rencana pembelian barang ke vendor.

**Alur** :

1. Admin membuka menu Transaksi, lalu pilih Pengadaan.
2. Admin klik Buat PO Baru.
3. Admin memilih vendor.
4. Admin menambahkan barang satu per satu (nama barang, jumlah, harga satuan, sub total).
5. Admin memilih aksi: Simpan sebagai Draft, atau langsung Submit.
6. Sistem menyimpan header dan detail PO.
7. Sistem menghitung subtotal, PPN 10 persen, dan total nilai secara otomatis.

**Status PO** :

| Aksi | Status Awal |
|------|-------------|
| Simpan Draft | D |
| Submit | S |

**Aturan Bisnis** :

- Draft dapat diedit atau dihapus.
- PO yang sudah Submit tidak dapat diedit, hanya bisa dihapus jika belum ada penerimaan.
- PPN dihitung dari subtotal (belum termasuk PPN).

---

### UC-03 : Menerima Barang dari Vendor

**Aktor** : Admin

**Deskripsi** : Admin mencatat barang yang datang dari vendor berdasarkan PO.

**Alur** :

1. Admin membuka menu Transaksi, lalu pilih Penerimaan.
2. Admin klik Buat Penerimaan Baru.
3. Admin memilih PO (hanya PO dengan status Submitted atau Processing yang tersedia).
4. Sistem menampilkan detail barang dari PO beserta jumlah yang sudah diterima sebelumnya.
5. Admin mengisi jumlah terima dan harga satuan terima untuk setiap barang.
6. Admin menyimpan.
7. Sistem akan:
   - Insert ke tabel `penerimaan` dan `detail_penerimaan`.
   - Insert ke `kartu_stok` dengan jenis transaksi Masuk.
   - Update status PO menjadi Processing jika belum lengkap, atau Complete jika seluruh barang sudah diterima.
   - Validasi: jumlah terima baru tidak boleh melebihi sisa qty yang dipesan.

**Aturan Bisnis** :

- Satu PO bisa menerima beberapa kali (penerimaan parsial).
- Stok barang bertambah otomatis setiap kali ada penerimaan.
- Penerimaan yang sudah dibuat bisa dibatalkan, dan stok akan otomatis dikurangi (dicatat sebagai kartu stok keluar).

---

### UC-04 : Transaksi Penjualan

**Aktor** : Admin

**Deskripsi** : Admin mencatat penjualan barang kepada pelanggan.

**Alur** :

1. Admin membuka menu Transaksi, lalu pilih Penjualan.
2. Admin klik Buat Transaksi Baru.
3. Admin memilih barang dari autocomplete. Sistem hanya menampilkan barang dengan stok lebih dari 0.
4. Sistem otomatis menghitung harga jual dengan function `fn_harga_jual(idbarang)` yang memperhitungkan margin aktif.
5. Admin memasukkan jumlah beli untuk setiap barang.
6. Sistem menghitung:
   - Subtotal = harga jual x jumlah.
   - PPN 10 persen dari subtotal.
   - Total nilai = subtotal + PPN.
7. Admin menyimpan transaksi.
8. Sistem akan:
   - Validasi stok cukup menggunakan function `fn_stok_barang`.
   - Insert ke tabel `penjualan` dan `detail_penjualan`.
   - Insert ke `kartu_stok` dengan jenis transaksi Keluar.
   - Mengurangi stok barang.

**Aturan Bisnis** :

- Harga jual dihitung otomatis, admin tidak bisa mengubah manual.
- PPN ditambahkan di akhir (subtotal + 10 persen PPN = total).
- Transaksi yang sudah dibuat bisa dibatalkan, stok akan otomatis dikembalikan (dicatat sebagai kartu stok masuk).

---

### UC-05 : Melihat Kartu Stok

**Aktor** : Admin

**Deskripsi** : Admin memantau histori keluar masuk barang.

**Alur** :

1. Admin membuka menu Transaksi, lalu pilih Kartu Stok.
2. Sistem menampilkan seluruh histori kartu stok, diurutkan berdasarkan waktu.
3. Admin dapat memfilter berdasarkan nama barang.
4. Setiap baris menampilkan: tanggal, jenis transaksi (masuk atau keluar), jumlah masuk, jumlah keluar, dan sisa stok.

**Aturan Bisnis** :

- Kartu stok adalah append only (tidak bisa diedit manual).
- Setiap perubahan stok dari transaksi akan tercatat otomatis.

---

## Diagram Alur Sederhana

```
[Master Setup] --> [Buat PO] --> [Submit PO]
                                       |
                                       v
                              [Penerimaan Barang]
                                       |
                          +------------+-------------+
                          v                          v
                  [Stok Bertambah]            [PO Complete]
                          |
                          v
                  [Penjualan ke Pelanggan]
                          |
                          v
                  [Stok Berkurang]
                          |
                          v
                  [Kartu Stok Tercatat]
```

## Aturan Bisnis Lintas Modul

1. **PPN 10 persen** : diterapkan pada Pengadaan dan Penjualan.
2. **Stok Real Time** : dihitung dari kartu_stok, bukan dari field statis di tabel barang.
3. **Harga Jual Dinamis** : dihitung dari harga pokok + margin aktif, melalui function database.
4. **Margin Tunggal** : hanya satu margin yang bisa aktif pada satu waktu.
5. **Audit Trail** : setiap transaksi pembelian, penerimaan, dan penjualan tercatat dengan user yang melakukannya.