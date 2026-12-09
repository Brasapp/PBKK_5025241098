<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-6">
  <div class="card card-body p-4 text-center">
    <div class="badge text-bg-warning align-self-center mb-2">SANDBOX PAYMENT GATEWAY</div>
    <h1 class="h4 fw-bold"><?= esc($methods[$payment['payment_method']] ?? $payment['payment_method']) ?></h1>
    <p class="text-muted mb-1">Referensi <code><?= esc($payment['payment_reference']) ?></code> · Booking <?= esc($booking['booking_code']) ?></p>
    <p class="display-6 fw-bold text-primary"><?= rupiah($payment['amount']) ?></p>
    <p class="small text-muted">Halaman simulasi. Tombol di bawah mengirim callback bertanda tangan HMAC ke webhook, sama seperti gateway sungguhan.</p>
    <?php if ($payment['payment_status'] === 'pending'): ?>
      <?= form_open('sandbox/pay/' . $payment['payment_reference'], ['class' => 'd-flex gap-2 justify-content-center']) ?>
        <button name="result" value="paid" class="btn btn-success btn-lg"><i class="bi bi-check-circle"></i> Bayar</button>
        <button name="result" value="failed" class="btn btn-outline-danger btn-lg">Gagalkan</button>
      <?= form_close() ?>
    <?php else: ?>
      <p>Status: <?= status_badge($payment['payment_status']) ?></p>
    <?php endif ?>
    <a class="small mt-3" href="<?= site_url('customer/bookings/' . $booking['booking_code']) ?>">Kembali ke booking</a>
  </div>
</div></div>
<?= $this->endSection() ?>
