<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $b = $booking; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
  <h1 class="h3 fw-bold mb-0">Booking <code><?= esc($b['booking_code']) ?></code> <?= status_badge($b['status']) ?></h1>
  <a href="<?= site_url('customer/bookings') ?>">&larr; Riwayat</a>
</div>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="card card-body mb-4">
      <h2 class="h5 fw-semibold"><?= esc($b['event_name']) ?></h2>
      <p class="text-muted small mb-3"><i class="bi bi-calendar3"></i> <?= tgl($b['event_date']) ?> <?= substr($b['start_time'], 0, 5) ?> · <i class="bi bi-geo-alt"></i> <?= esc($b['venue']) ?></p>
      <table class="table">
        <thead><tr><th>Tiket</th><th class="text-end">Harga</th><th class="text-end">Qty</th><th class="text-end">Subtotal</th></tr></thead>
        <tbody>
        <?php foreach ($items as $i): ?>
          <tr><td><?= esc($i['ticket_name']) ?></td><td class="text-end"><?= rupiah($i['unit_price']) ?></td><td class="text-end"><?= $i['quantity'] ?></td><td class="text-end"><?= rupiah($i['subtotal']) ?></td></tr>
        <?php endforeach ?>
        </tbody>
        <tfoot>
          <tr><td colspan="3" class="text-end">Biaya admin</td><td class="text-end"><?= rupiah($b['admin_fee']) ?></td></tr>
          <?php if ($b['discount'] > 0): ?><tr><td colspan="3" class="text-end">Diskon</td><td class="text-end">-<?= rupiah($b['discount']) ?></td></tr><?php endif ?>
          <tr class="fw-bold"><td colspan="3" class="text-end">Total</td><td class="text-end"><?= rupiah($b['total_amount']) ?></td></tr>
        </tfoot>
      </table>
      <div class="small text-muted">Pemesan: <?= esc($b['customer_name']) ?> · <?= esc($b['customer_email']) ?> <?= esc($b['customer_phone'] ?? '') ?></div>
    </div>

    <?php if ($tickets): ?>
    <div class="card card-body">
      <h2 class="h5 fw-semibold">E-Ticket</h2>
      <ul class="list-group list-group-flush">
        <?php foreach ($tickets as $t): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <span><code><?= esc($t['ticket_code']) ?></code> <?= status_badge($t['status']) ?></span>
            <a class="btn btn-sm btn-outline-primary" href="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
          </li>
        <?php endforeach ?>
      </ul>
      <a class="mt-2" href="<?= site_url('customer/tickets') ?>">Lihat QR Code di Tiket Saya</a>
    </div>
    <?php endif ?>
  </div>

  <div class="col-lg-5">
    <?php if ($b['status'] === 'pending'): ?>
      <div class="card card-body mb-4">
        <h2 class="h5 fw-semibold">Pembayaran</h2>
        <p class="small">Bayar sebelum <strong><?= tgl($b['expired_at'], true) ?> WIB</strong>
          (<span id="countdown" data-until="<?= strtotime($b['expired_at']) * 1000 ?>"></span>). Setelah itu booking kedaluwarsa dan tiket dilepas.</p>
        <?= form_open('customer/payments') ?>
          <input type="hidden" name="booking_code" value="<?= esc($b['booking_code']) ?>">
          <?php foreach ($methods as $k => $label): ?>
            <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="<?= $k ?>" id="m<?= $k ?>" <?= $k === array_key_first($methods) ? 'checked' : '' ?>><label class="form-check-label" for="m<?= $k ?>"><?= esc($label) ?></label></div>
          <?php endforeach ?>
          <button class="btn btn-accent w-100 mt-3"><i class="bi bi-wallet2"></i> Bayar <?= rupiah($b['total_amount']) ?></button>
        <?= form_close() ?>
        <?= form_open('customer/bookings/' . $b['booking_code'] . '/cancel', ['class' => 'mt-2', 'data-confirm' => 'Batalkan booking ini?']) ?>
          <button class="btn btn-link text-danger w-100">Batalkan booking</button>
        <?= form_close() ?>
      </div>
    <?php endif ?>
    <div class="card card-body">
      <h2 class="h6 fw-semibold">Riwayat Pembayaran</h2>
      <?php foreach ($payments as $p): ?>
        <div class="d-flex justify-content-between small border-bottom py-1">
          <span><code><?= esc($p['payment_reference']) ?></code><br><?= esc($methods[$p['payment_method']] ?? $p['payment_method']) ?> · <?= tgl($p['created_at'], true) ?></span>
          <span><?= status_badge($p['payment_status']) ?></span>
        </div>
      <?php endforeach ?>
      <?php if (! $payments): ?><p class="small text-muted mb-0">Belum ada percobaan pembayaran.</p><?php endif ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
  const cd = document.getElementById('countdown');
  if (cd) setInterval(() => {
    const s = Math.max(0, Math.floor((cd.dataset.until - Date.now()) / 1000));
    cd.textContent = s ? `${Math.floor(s / 60)}m ${s % 60}s lagi` : 'waktu habis';
  }, 1000);
</script>
<?= $this->endSection() ?>
