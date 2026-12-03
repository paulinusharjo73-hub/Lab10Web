# Lab10Web – PHP OOP dan Framework Modular

**Praktikum 10 – Pemrograman Web**
Nama : Paulinus Risaldi Harjo
NIM  : 312510452

## Deskripsi Project
Aplikasi PHP berbasis OOP dengan struktur modular: class library (`Form`, `Database`), front controller dengan routing whitelist, template bersama, serta modul CRUD **artikel** dan **kategori**. Folder `lab10_php_oop` juga berisi file latihan (Mobil, Mahasiswa, Produk, Form, Database). Laporan lengkap ada di `Laporan_Praktikum_10.docx`.

## Kebutuhan Perangkat
- XAMPP/Laragon (Apache dengan `mod_rewrite`, PHP 8.x)
- MySQL/MariaDB
- Browser dan Visual Studio Code

## Instalasi
1. Salin folder `lab10_php_oop` ke `htdocs` (XAMPP).
2. Pastikan `mod_rewrite` aktif dan `AllowOverride All`.
3. Import `lab10_php_oop/database.sql` lewat phpMyAdmin.
4. Sesuaikan `lab10_php_oop/config.php` (host, username, password, db_name, base_url).
5. Jika nama folder berbeda, ubah juga `RewriteBase` di `.htaccess`.

## Konfigurasi Database
```php
$config = ["host"=>"localhost","username"=>"root","password"=>"","db_name"=>"latihan_oop","base_url"=>"/lab10_php_oop"];
```
Tabel: `users`, `kategori`, `artikel`.

## Struktur Folder
```
Lab10Web/
├── README.md
├── Laporan_Praktikum_10.docx
├── screenshots/
└── lab10_php_oop/
    ├── .htaccess
    ├── config.php
    ├── database.sql
    ├── index.php            # front controller + router
    ├── class/               # Form.php, Database.php
    ├── module/
    │   ├── artikel/         # index, tambah, ubah, hapus, _form
    │   └── kategori/        # index, tambah, ubah, hapus
    ├── template/            # header, sidebar, footer
    ├── mobil.php, latihan1_mahasiswa.php, latihan_produk.php
    ├── form_input.php, terima_form.php
    └── test_koneksi.php, form_user.php
```

## Daftar Route
| URL | Fungsi |
|---|---|
| `/lab10_php_oop/artikel/index` | Daftar artikel |
| `/lab10_php_oop/artikel/tambah` | Tambah artikel |
| `/lab10_php_oop/artikel/ubah?id=1` | Ubah artikel |
| `/lab10_php_oop/artikel/hapus` | Hapus artikel (POST) |
| `/lab10_php_oop/kategori/index` | Daftar kategori |
| `/lab10_php_oop/kategori/tambah` | Tambah kategori |
| `/lab10_php_oop/kategori/ubah?id=1` | Ubah kategori |
| `/lab10_php_oop/kategori/hapus` | Hapus kategori (POST) |
| route lain | 404 |

## Langkah Pengujian
1. `/lab10_php_oop/test_koneksi.php` → "Koneksi database berhasil."
2. `/lab10_php_oop/artikel/index` → tabel artikel tampil dengan template.
3. `/lab10_php_oop/artikel/tambah` → isi form lalu simpan.
4. Klik Hapus → konfirmasi → artikel terhapus.
5. `/lab10_php_oop/admin/rahasia` → 404.

## Hasil Pengujian
| | |
|---|---|
| ![Koneksi](screenshots/01_koneksi_database.png) | ![Daftar](screenshots/02_daftar_artikel_kosong.png) |
| ![Form tambah](screenshots/03_form_tambah_artikel.png) | ![Tambah berhasil](screenshots/04_artikel_berhasil_ditambah.png) |
| ![Konfirmasi hapus](screenshots/05_konfirmasi_hapus.png) | ![Hapus berhasil](screenshots/06_artikel_berhasil_dihapus.png) |
| ![404](screenshots/07_halaman_404.png) | |

## Kendala dan Solusi
| Kendala | Solusi |
|---|---|
| Pesan "Error #1046 No database selected" saat import `database.sql` | Pesan muncul pada ringkasan perintah `CREATE DATABASE` dan `USE`. Database dan tabel tetap terbentuk, jadi tidak perlu perbaikan. |
