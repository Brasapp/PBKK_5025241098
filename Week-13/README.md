# Week 13 — Instalasi Laravel & Hello World

| | |
|---|---|
| **Nama** | Bramantya Saputra |
| **NRP** | 5025241098 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |

## Isi folder

[`hello-laravel/`](hello-laravel/) adalah proyek **Laravel 12** baru (dibuat dengan `composer create-project laravel/laravel`) yang ditambah halaman Hello World.

| File | Keterangan |
|---|---|
| `routes/web.php` | Rute `/hello`, `/hello/{name}` dan `/hello-text` |
| `app/Http/Controllers/HelloController.php` | Controller yang mengembalikan view |
| `resources/views/hello.blade.php` | Template Blade *"Hello, {nama}!"* |
| `tests/Feature/HelloWorldTest.php` | Pengujian rute |

| URL | Hasil |
|---|---|
| `/` | Halaman *welcome* bawaan Laravel (bukti instalasi berhasil) |
| `/hello` | **Hello, World!**: Route → Controller → Blade |
| `/hello/Bramantya` | *Hello, Bramantya!* (hanya huruf, spasi dan `-`; input lain → 404) |
| `/hello-text` | Teks `Hello, World!` langsung dari closure rute |

## Instalasi dan menjalankan

Prasyarat: **PHP ≥ 8.2** dengan ekstensi `openssl`, `pdo`, `mbstring`, `tokenizer`, `xml`, `ctype`, `fileinfo` (aktif di XAMPP), serta **Composer**.

```bash
cd hello-laravel
composer install
cp .env.example .env
php artisan key:generate   # wajib: tanpa APP_KEY Laravel menampilkan error 500
php artisan serve          # http://localhost:8000/hello
```

Contoh ini tidak memakai database: `SESSION_DRIVER` dan `CACHE_STORE` di `.env.example` diset ke `file`, jadi tidak perlu `migrate`.

Pengujian: `php artisan test` (4 test).
