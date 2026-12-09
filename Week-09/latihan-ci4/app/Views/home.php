<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="text-center mb-4">
    <h1 class="fw-bold">Latihan Framework CodeIgniter 4</h1>
    <p class="text-muted">Dua aplikasi latihan berbasis pola Model–View–Controller.</p>
</div>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h4><i class="bi bi-mortarboard text-primary"></i> Latihan 1 — SIAKAD</h4>
                <p>Sistem Informasi Akademik sederhana: tambah, lihat, cari, ubah, dan hapus data mahasiswa.</p>
                <a href="<?= site_url('siakad') ?>" class="btn btn-primary">Buka SIAKAD</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <h4><i class="bi bi-shop text-success"></i> Latihan 2 — Toko Online</h4>
                <p>Katalog produk untuk pembeli dan halaman pengelolaan produk (CRUD) untuk penjual.</p>
                <a href="<?= site_url('toko') ?>" class="btn btn-success">Lihat Katalog</a>
                <a href="<?= site_url('toko/kelola') ?>" class="btn btn-outline-success">Kelola Produk</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
