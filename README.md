# Website Rental Mobil — CodeIgniter 4

Aplikasi CRUD sederhana untuk mengelola data mobil rental, dibuat menggunakan **CodeIgniter 4** dengan konsep **Model - Controller - View - Route**, sesuai materi Praktikum Web Programming Bab 5.

## Fitur

- **Halaman Beranda (publik)** — katalog mobil dengan foto, harga sewa, status, dan pencarian.
- **Halaman Admin** (`/mobil`) — kelola data mobil: tambah, lihat, ubah, hapus (CRUD lengkap).
- Validasi form, flash message sukses/gagal, upload foto mobil (opsional).
- Query Builder CodeIgniter 4 pada `MobilModel` (contoh: pencarian `LIKE`, hitung statistik).

Field data mobil (tabel `tb_mobil`): **No. Polisi, Nama Mobil, Merk, Tahun, Harga Sewa/Hari, Status, Foto**.

## Struktur Penting

```
app/Models/MobilModel.php        -> Model (koneksi ke tabel tb_mobil)
app/Controllers/Mobil.php        -> Controller CRUD (index, create, store, edit, update, delete)
app/Controllers/Home.php         -> Controller halaman beranda/katalog
app/Views/mobil/                 -> View admin (index, create, edit)
app/Views/home/index.php         -> View katalog publik
app/Views/templates/             -> Header & footer bersama
app/Config/Routes.php            -> Routing
db_rental_mobil.sql              -> Dump database untuk diimport ke phpMyAdmin
```

## Cara Menjalankan (XAMPP / Laragon)

1. **Import database**
   - Buka phpMyAdmin, klik **Import**, pilih file `db_rental_mobil.sql`.
   - Ini akan membuat database `db_rental_mobil` beserta tabel `tb_mobil` dan beberapa data contoh.

2. **Salin folder project**
   - Salin seluruh folder ini ke `htdocs` (XAMPP) atau folder project Laragon.

3. **Cek konfigurasi database**
   - Buka file `.env`, pastikan bagian berikut sesuai dengan MySQL di komputer kamu (defaultnya sudah cocok untuk XAMPP standar: user `root`, tanpa password):
     ```
     database.default.hostname = localhost
     database.default.database = db_rental_mobil
     database.default.username = root
     database.default.password =
     database.default.DBDriver = MySQLi
     database.default.port = 3306
     ```

4. **Jalankan aplikasi**

   Ada 2 cara:

   **Cara A — pakai `spark serve` (disarankan, tidak perlu setting Apache)**
   ```
   php spark serve
   ```
   Lalu buka `http://localhost:8080` di browser.

   **Cara B — lewat Apache XAMPP/Laragon**
   - Akses lewat `http://localhost/nama-folder-project/public/`
   - Jika ingin URL tanpa `index.php` dan tanpa `/public/`, aktifkan `mod_rewrite` di Apache dan arahkan document root ke folder `public/` (opsional, tidak wajib untuk praktikum).

5. Buka `/mobil` untuk masuk ke halaman kelola data (admin).

## Catatan

- Folder `public/uploads/` dipakai untuk menyimpan foto mobil yang diunggah — pastikan folder ini writable.
- Validasi & pesan error sudah dalam Bahasa Indonesia.
- Kode sudah diuji berjalan penuh (create, read, update, delete) sebelum diberikan ke kamu.
