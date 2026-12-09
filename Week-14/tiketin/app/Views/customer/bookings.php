<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-3">Riwayat Pemesanan</h1>
<div class="card card-body"><?= view('customer/_booking_table', ['bookings' => $bookings, 'dt' => true]) ?></div>
<?= $this->endSection() ?>
