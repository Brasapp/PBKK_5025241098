# Week 10 — MVC & Routing CodeIgniter 4: Landing Page ShopEase

| | |
|---|---|
| **Nama** | Bramantya Saputra |
| **NRP** | 5025241098 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |

## Isi folder

[`shopease/`](shopease/) berisi landing page toko online **ShopEase** (CodeIgniter 4.7, Bootstrap 5).

## Routing (`app/Config/Routes.php`)

| URL | Controller::method | Nama rute |
|---|---|---|
| `/` | `Home::index` (landing page) | `home` |
| `/products` (`?category=fashion`) | `Shop::index` | `products` |
| `/products/{slug}` | `Shop::show` | `product` |
| `/about` | `Pages::about` | `about` |
| URL lain | `Pages::notFound` via `set404Override()` | — |

Semua link memakai `url_to('nama-rute')`, jadi URL cukup diubah di satu tempat.

## Pemisahan MVC

- **Model:** `app/Models/ProductModel.php` adalah penyedia data (kategori, produk, testimoni). Untuk pertemuan ini datanya masih array statis; di Week 12 diganti dengan tabel MySQL tanpa mengubah view.
- **Controller:** `Home`, `Shop` dan `Pages` hanya mengambil data dari model lalu memanggil `view()`.
- **View:**
  - Layout `layouts/main.php`.
  - Partial `partials/navbar.php`, `footer.php` dan `product_card.php`.
  - Halaman `home/index.php` berisi hero, keunggulan, kategori, produk unggulan, promo dan testimoni.
- **Aset statis:** `public/css/shopease.css`. Helper `rupiah()` ada di `app/Helpers/shop_helper.php` dan di-autoload.

## Penanganan kasus khusus

- `/` langsung memuat landing page, tanpa 404.
- Produk atau URL tidak dikenal menampilkan halaman 404 bertema ShopEase (status 404).
- Jika data kosong, muncul pesan *"Belum ada produk..."* sehingga halaman tetap ter-render.
- Kategori yang tidak dikenal di `?category=` menampilkan semua produk.

## Menjalankan

```bash
cd shopease
composer install
cp .env.example .env
php spark serve        # http://localhost:8080
```

Halaman ini belum memakai database. Pengujian: `vendor/bin/phpunit` (5 test).
