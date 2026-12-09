<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="hero p-4 p-md-5 mb-5">
  <h1 class="fw-bold display-6">Temukan acara terbaik, pesan tiketnya dalam hitungan menit.</h1>
  <p class="lead opacity-75">Seminar, konser, festival, hingga kegiatan komunitas — e-ticket dengan QR Code langsung di akun Anda.</p>
  <form action="<?= site_url('events') ?>" class="row g-2 mt-3" role="search">
    <div class="col-md-6"><input name="q" class="form-control form-control-lg" placeholder="Cari acara, lokasi..." aria-label="Cari acara"></div>
    <div class="col-md-3">
      <select name="category" class="form-select form-select-lg" aria-label="Kategori">
        <option value="">Semua kategori</option>
        <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>"><?= esc($c['category_name']) ?></option><?php endforeach ?>
      </select>
    </div>
    <div class="col-md-3 d-grid"><button class="btn btn-accent btn-lg"><i class="bi bi-search"></i> Cari</button></div>
  </form>
</section>

<div class="d-flex flex-wrap gap-2 mb-5">
  <?php foreach ($categories as $c): ?>
    <a class="btn btn-outline-primary rounded-pill" href="<?= site_url('events?category=' . $c['id']) ?>"><?= esc($c['category_name']) ?></a>
  <?php endforeach ?>
</div>

<?php if ($popular): ?>
<h2 class="h4 fw-semibold mb-3"><i class="bi bi-fire text-warning"></i> Event Populer</h2>
<div class="row g-4 mb-5"><?php foreach ($popular as $e) echo view('partials/event_card', ['e' => $e]) ?></div>
<?php endif ?>

<h2 class="h4 fw-semibold mb-3">Event Terbaru</h2>
<div class="row g-4">
  <?php foreach ($latest as $e) echo view('partials/event_card', ['e' => $e]) ?>
  <?php if (! $latest): ?><p class="text-muted">Belum ada acara yang dipublikasikan.</p><?php endif ?>
</div>
<?= $this->endSection() ?>
