<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5 text-center">
    <i class="bi bi-emoji-frown display-1 text-brand"></i>
    <h1 class="fw-bold mt-3">404 — Halaman Tidak Ditemukan</h1>
    <p class="text-muted">Maaf, halaman yang kamu cari tidak tersedia atau sudah dipindahkan.</p>
    <a href="<?= url_to('home') ?>" class="btn btn-brand">Kembali ke Beranda</a>
</div>
<?= $this->endSection() ?>
