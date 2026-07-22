# Arsitektur Aplikasi

Dokumen ini menjelaskan arsitektur teknis Sistem Manajemen Depot, termasuk pola yang digunakan, alur request, dan lapisan aplikasi.

## Pola Arsitektur

Aplikasi mengikuti pola **MVC (Model View Controller)** standar Laravel dengan beberapa penyesuaian:

- **Model** : Eloquent ORM untuk tabel biasa, dan class Model sederhana (tanpa timestamps) untuk view database (`*Vu`).
- **View** : Blade template dengan Bootstrap 5.
- **Controller** : Mengatur alur request, validasi, transaksi database, dan response.

## Alur Request

```
Browser -> Route -> Middleware auth -> Controller -> Model / DB -> View -> Browser
```

Setiap request yang masuk melewati tahapan:

1. **Routing** : `routes/web.php` mencocokkan URL dengan controller method.
2. **Middleware** : `auth` memastikan user sudah login. `guest` memastikan user belum login untuk halaman login.
3. **Controller** : Memvalidasi input, menjalankan query, dan mengembalikan view atau response.
4. **View** : Blade template menerima data dan me render HTML.

## Konvensi Penamaan

| Aspek | Konvensi |
|-------|----------|
| Primary key tabel | `id<namatabel>` (contoh: `idbarang`, `idvendor`) |
| Tabel master | Lowercase singular (contoh: `barang`, `vendor`, `satuan`) |
| Foreign key | `<referenced_table>_<column>` atau `id<target>` |
| View DB | `<namatabel>_vu` (contoh: `barang_vu`, `kartu_stok_vu`) |
| Function DB | `fn_<deskripsi>` (contoh: `fn_harga_jual`, `fn_stok_barang`) |

## Lapisan Aplikasi

### Lapisan Presentasi

Berada di `resources/views/`. Terdiri dari:

- `auth/` : Halaman login.
- `layouts/` : Layout utama (header, sidebar, footer).
- `master/` : Tampilan untuk modul data master.
- `transaksi/` : Tampilan untuk modul transaksi.
- `dashboard.blade.php` : Halaman utama setelah login.

### Lapisan Logika

Berada di `app/Http/Controllers/`. Setiap controller mewakili satu modul fitur dan menangani:

- Validasi input request.
- Akses data melalui Model.
- Transaksi database (`DB::beginTransaction`).
- Return response (redirect atau JSON untuk DataTables).

### Lapisan Data

Berada di `app/Models/`. Model Eloquent memetakan tabel dan view di database. Class khusus dengan akhiran `Vu` digunakan untuk view database yang tidak mendukung insert atau update.

## Objek Database

### View

View digunakan untuk menyederhanakan query yang sering dipakai, terutama untuk:

- Menggabungkan tabel master dengan tabel relasi.
- Format data yang siap ditampilkan (contoh: format badan hukum, format rupiah).
- Menghitung field aggregat (contoh: total nilai, sisa stok).

### Function

Function digunakan untuk:

- Menghitung harga jual akhir (`fn_harga_jual`).
- Mengambil stok terkini barang (`fn_stok_barang`).

Function dipanggil dari controller menggunakan raw query:

```php
DB::select('SELECT fn_harga_jual(?) as harga', [$idbarang]);
```

### Transaksi Database

Controller menggunakan `DB::beginTransaction()`, `DB::commit()`, dan `DB::rollBack()` untuk menjaga atomicity, terutama pada:

- **Penjualan** : insert header, insert detail, update stok (lewat kartu_stok).
- **Penerimaan** : insert header, insert detail, update status PO, insert kartu_stok.
- **Pengadaan** : insert header, insert detail (untuk mode draft dan submit).

## Konfigurasi Tambahan

- **Yajra DataTables** : untuk rendering tabel dengan server side processing, sehingga data besar tetap responsif.
- **CSRF Protection** : diaktifkan pada seluruh form POST melalui `csrf_token()`.
- **Session** : driver session bawaan Laravel untuk autentikasi.