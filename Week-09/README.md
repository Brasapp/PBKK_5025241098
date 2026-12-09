# Week 9 — Framework CodeIgniter 4: Latihan 1 (SIAKAD) & Latihan 2 (Toko Online)

| | |
|---|---|
| **Nama** | Bramantya Saputra |
| **NRP** | 5025241098 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |

## Isi folder

[`latihan-ci4/`](latihan-ci4/) berisi satu proyek CodeIgniter 4.7 dengan dua latihan:

| URL | Latihan | Isi |
|---|---|---|
| `/` | — | Halaman pilihan latihan |
| `/siakad` | **Latihan 1 — SIAKAD** | CRUD data mahasiswa: daftar, cari, tambah, ubah, hapus |
| `/toko` | **Latihan 2 — Toko Online** | Katalog produk (cari dan filter kategori) serta halaman detail |
| `/toko/kelola` | Latihan 2 | CRUD data produk |

## Struktur MVC

| Lapisan | File |
|---|---|
| Routing | `app/Config/Routes.php` (rute dikelompokkan dengan `$routes->group()`; auto-routing nonaktif) |
| Model | `app/Models/MahasiswaModel.php`, `ProdukModel.php` (beserta aturan validasi dan pesan bahasa Indonesia) |
| Controller | `app/Controllers/Mahasiswa.php`, `Toko.php`, `Produk.php`, `Home.php` |
| View | `app/Views/layouts/main.php` (layout Bootstrap 5), `siakad/*`, `toko/*` |
| Database | `app/Database/Migrations/*`, `app/Database/Seeds/DemoSeeder.php` |

## Validasi dan penanganan error

- **Mahasiswa:** NIM 10 digit angka dan unik (saat edit, NIM sendiri tidak dianggap duplikat), nama, email, prodi dari daftar, angkatan ≥ 2000, IPK 0–4.
- **Produk:** nama, kategori dari daftar, harga > 0, stok ≥ 0.
- Pesan error ditampilkan di atas form dan input lama dikembalikan (`old()`).
- ID yang tidak ada (mis. `/siakad/999/edit`) menghasilkan 404.
- Form memakai token **CSRF**, dan semua output di-escape dengan `esc()`.

## Menjalankan (XAMPP)

```bash
cd latihan-ci4
composer install
cp .env.example .env              # database: pbkk_latihan_ci4, user root
# buat database "pbkk_latihan_ci4" lewat phpMyAdmin
php spark migrate
php spark db:seed DemoSeeder
php spark serve                   # http://localhost:8080
```

Pengujian otomatis (7 test, memakai SQLite in-memory): `vendor/bin/phpunit`
