<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $b = $booking; ?>
<a href="<?= site_url('admin/bookings') ?>">&larr; Pemesanan</a>
<h1 class="h3 fw-bold mb-3">Booking <code><?= esc($b['booking_code']) ?></code> <?= status_badge($b['status']) ?></h1>
<div class="row g-4">
  <div class="col-lg-6"><div class="card card-body">
    <p class="mb-1"><strong><?= esc($b['event_name']) ?></strong> · <?= tgl($b['event_date']) ?></p>
    <p class="small text-muted">Pemesan: <?= esc($b['customer_name']) ?> · <?= esc($b['customer_email']) ?> · <?= esc($b['customer_phone'] ?? '') ?></p>
    <table class="table table-sm">
      <?php foreach ($items as $i): ?><tr><td><?= esc($i['ticket_name']) ?> × <?= $i['quantity'] ?></td><td class="text-end"><?= rupiah($i['subtotal']) ?></td></tr><?php endforeach ?>
      <tr><td>Biaya admin</td><td class="text-end"><?= rupiah($b['admin_fee']) ?></td></tr>
      <tr class="fw-bold"><td>Total</td><td class="text-end"><?= rupiah($b['total_amount']) ?></td></tr>
    </table>
  </div></div>
  <div class="col-lg-6">
    <div class="card card-body mb-4"><h2 class="h6 fw-semibold">Pembayaran</h2>
      <?php foreach ($payments as $p): ?>
        <div class="d-flex justify-content-between align-items-center small border-bottom py-1">
          <span><code><?= esc($p['payment_reference']) ?></code> · <?= esc($p['payment_method']) ?> · <?= rupiah($p['amount']) ?></span>
          <span><?= status_badge($p['payment_status']) ?>
          <?php if ($p['payment_status'] === 'pending' && $b['status'] === 'pending'): ?>
            <?= form_open("admin/payments/{$p['id']}/verify", ['class' => 'd-inline', 'data-confirm' => 'Verifikasi manual pembayaran ini?']) ?><button class="btn btn-sm btn-success">Verifikasi</button><?= form_close() ?>
          <?php endif ?></span>
        </div>
      <?php endforeach ?>
    </div>
    <div class="card card-body"><h2 class="h6 fw-semibold">E-Ticket</h2>
      <?php foreach ($tickets as $t): ?><div class="small border-bottom py-1"><code><?= esc($t['ticket_code']) ?></code> <?= esc($t['attendee_name']) ?> <?= status_badge($t['status']) ?></div><?php endforeach ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
