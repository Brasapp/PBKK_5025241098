# Week 12 — Implementasi CRUD dalam CodeIgniter (ShopEase)

| | |
|---|---|
| **Nama** | Bramantya Saputra |
| **NRP** | 5025241098 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |

## Isi folder

[`shopease/`](shopease/) adalah ShopEase dari Week 11 yang ditambah **CRUD kategori dan produk** di MySQL, plus dashboard admin dengan sidebar.
Landing page dan katalog sekarang membaca data dari database.

| Komponen | File |
|---|---|
| Migrasi | `app/Database/Migrations/2026-11-08-000001_CreateCatalog.php`: tabel `categories` dan `products` (FK `category_id`, **ON DELETE RESTRICT**) |
| Seeder | `DatabaseSeeder` → `UserSeeder` + `CatalogSeeder` |
| Model | `CategoryModel`, `ProductModel`: aturan validasi, pesan, slug otomatis, query JOIN |
| Controller | `app/Controllers/Admin/Dashboard.php`, `Categories.php`, `Products.php` |
| Filter | `AdminFilter` (`admin`), dipasang bersama `auth` pada grup rute `/admin` |
| View | `app/Views/layouts/admin.php` (sidebar), `admin/dashboard.php`, `admin/categories/*`, `admin/products/*` |

## Rute admin (wajib login sebagai **admin**)

| Method | URL | Aksi |
|---|---|---|
| GET | `/admin` | Dashboard: jumlah produk, kategori, stok habis, pelanggan, dan produk terbaru |
| GET | `/admin/products` (`?q=&category=`) | Daftar produk, dengan pencarian, filter dan paginasi |
| GET / POST | `/admin/products/new`, `/admin/products` | Form dan simpan produk baru |
| GET / POST | `/admin/products/{id}/edit`, `/admin/products/{id}` | Form dan simpan perubahan |
| POST | `/admin/products/{id}/delete` | Hapus |
| … | `/admin/categories…` | Pola yang sama untuk kategori |

## Validasi dan penanganan kasus khusus

- **Produk:**
  - kategori wajib dan harus ada di database (`is_not_unique`);
  - nama 3–120 karakter dan unik;
  - harga dan harga coret bilangan bulat > 0;
  - stok bilangan bulat ≥ 0.
- **Kategori:** nama 3–60 karakter dan unik; ikon harus berformat `bi-…`.
- Error tampil per-field (`is-invalid`) dan dalam ringkasan, dan isian lama dikembalikan.
- ID yang tidak ada saat lihat, ubah atau hapus → halaman 404.
- **Kategori yang masih punya produk tidak bisa dihapus.** Controller menolak dengan pesan, dan FK `RESTRICT` juga mencegahnya di level database.
- Pelanggan (bukan admin) yang membuka `/admin…` dialihkan ke beranda; tamu dialihkan ke login.

## Menjalankan

```bash
cd shopease
composer install
cp .env.example .env              # database: shopease
php spark migrate
php spark db:seed DatabaseSeeder  # akun + kategori + produk
php spark serve                   # login admin@shopease.id / password123 → menu Admin
```

Pengujian: `vendor/bin/phpunit` (21 test: CRUD admin, autentikasi, landing page).
