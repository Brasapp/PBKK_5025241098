# Week 11 — Sistem Autentikasi ShopEase (CodeIgniter 4)

| | |
|---|---|
| **Nama** | Bramantya Saputra |
| **NRP** | 5025241098 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |

## Isi folder

[`shopease/`](shopease/) adalah landing page Week 10 yang ditambah **registrasi, login, logout, sesi dan proteksi rute**.

| Komponen | File |
|---|---|
| Migrasi tabel `users` | `app/Database/Migrations/2026-11-01-000001_CreateUsers.php` |
| Model | `app/Models/UserModel.php` (validasi, hashing otomatis, `attempt()`) |
| Controller | `app/Controllers/Auth.php` (register/login/logout), `Account.php` (halaman terproteksi) |
| Filter | `app/Filters/AuthFilter.php` (`auth`), `GuestFilter.php` (`guest`), didaftarkan di `app/Config/Filters.php` |
| View | `app/Views/auth/login.php`, `register.php`, `account/index.php`, `partials/flash.php` |
| Rute | `app/Config/Routes.php` |

## Alur

| Rute | Filter | Keterangan |
|---|---|---|
| `GET/POST /register` | `guest` | Validasi: nama, email unik, password ≥ 8 karakter, konfirmasi cocok. Password di-hash dengan `password_hash()` |
| `GET/POST /login` | `guest` | `password_verify()`, `session()->regenerate()` (mencegah session fixation), lalu redirect ke halaman yang tadi diminta |
| `POST /logout` | — | Data sesi dihapus dan ID sesi diganti. Logout hanya lewat POST + CSRF |
| `GET /account` | `auth` | Tamu diarahkan ke `/login` dengan pesan *"Silakan login terlebih dahulu."* |

### Penanganan kasus khusus

- Email sudah terdaftar → *"Email sudah terdaftar. Silakan login."* Email disimpan dalam huruf kecil, jadi `Budi@X.com` dan `budi@x.com` dianggap sama.
- Password salah atau email tidak ada → pesan umum *"Email atau kata sandi salah."*, supaya tidak membocorkan email mana yang terdaftar.
- Form kosong atau format salah → daftar error, dan input lama diisi ulang (kecuali password).
- Peran akun baru selalu `customer`; input `role` dari form diabaikan.
- Setelah logout, `/account` kembali mengarah ke login. Halaman dikirim dengan `Cache-Control: no-store`, jadi tombol *Back* tidak menampilkan halaman dari cache.
- Pengguna yang sudah login dialihkan dari `/login` dan `/register` ke `/account`.

## Menjalankan

```bash
cd shopease
composer install
cp .env.example .env              # database: shopease
php spark migrate
php spark db:seed UserSeeder      # admin@shopease.id / budi@shopease.id, password: password123
php spark serve
```

Pengujian: `vendor/bin/phpunit` (13 test: 8 autentikasi + 5 landing page).
