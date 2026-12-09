<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-3">Halo, <?= esc(session('user')['name']) ?></h1>
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card card-body stat"><div class="text-muted small">Menunggu pembayaran</div><div class="value"><?= $pending ?></div></div></div>
  <div class="col-md-4"><div class="card card-body stat"><div class="text-muted small">Booking lunas</div><div class="value"><?= $paid ?></div></div></div>
  <div class="col-md-4"><div class="card card-body stat"><div class="text-muted small">Tiket aktif</div><div class="value"><?= $tickets ?></div></div></div>
</div>
<div class="card card-body">
  <div class="d-flex justify-content-between"><h2 class="h5 fw-semibold">Pemesanan Terakhir</h2><a href="<?= site_url('customer/bookings') ?>">Lihat semua</a></div>
  <?= view('customer/_booking_table', ['bookings' => $bookings]) ?>
</div>
<?= $this->endSection() ?>
