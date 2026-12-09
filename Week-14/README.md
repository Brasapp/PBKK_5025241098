# Week 14 — Quiz: TIKETIN

| | |
|---|---|
| **Nama** | Bramantya Saputra |
| **NRP** | 5025241098 |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |

## Isi folder

| Folder | Keterangan |
|---|---|
| [`PRD/`](PRD/) | Product Requirements Document dari soal quiz (*PRD_Aplikasi_TIKETIN_CodeIgniter4.pdf*) |
| [`tiketin/`](tiketin/) | Aplikasi web TIKETIN — Online Ticket Booking & Management System (CodeIgniter 4, PHP 8.2, MySQL, Bootstrap 5) |

## Ringkasan

TIKETIN adalah aplikasi pemesanan tiket acara online. Pelanggan dapat mencari acara, memesan tiket, membayar,
dan menerima e-ticket ber-QR Code (juga dalam PDF). Organizer mengelola acara, kategori tiket, transaksi, dan laporan.
Petugas memindai QR Code saat check-in. Admin mengelola seluruh sistem.

Cara instalasi, akun demo, arsitektur, aturan bisnis, dan pengujian dijelaskan lengkap di
**[`tiketin/README.md`](tiketin/README.md)**.

## Menjalankan singkat

```bash
cd tiketin
composer install
cp .env.example .env        # isi user/password database
php spark migrate
php spark db:seed TiketinSeeder
php spark serve             # http://localhost:8080
```
