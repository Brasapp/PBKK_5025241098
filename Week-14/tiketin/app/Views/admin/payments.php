<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-3">Pembayaran</h1>
<div class="mb-3">
  <?php foreach (['' => 'Semua', 'pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed', 'expired' => 'Expired', 'refunded' => 'Refunded'] as $k => $l): ?>
    <a class="btn btn-sm <?= $status == $k ? 'btn-primary' : 'btn-outline-primary' ?>" href="?status=<?= $k ?>"><?= $l ?></a>
  <?php endforeach ?>
</div>
<div class="card card-body"><div class="table-responsive">
<table class="table align-middle datatable">
  <thead><tr><th>Referensi</th><th>Booking</th><th>Acara</th><th>Metode</th><th>Jumlah</th><th>Status</th><th>Dibuat</th><th>Dibayar</th><th></th></tr></thead>
  <tbody><?php foreach ($payments as $p): ?>
    <tr><td><code><?= esc($p['payment_reference']) ?></code></td>
      <td><a href="<?= site_url('admin/bookings/' . $p['booking_code']) ?>"><?= esc($p['booking_code']) ?></a></td>
      <td><?= esc($p['event_name']) ?></td><td><?= esc($p['payment_method']) ?></td><td><?= rupiah($p['amount']) ?></td>
      <td><?= status_badge($p['payment_status']) ?></td><td data-order="<?= $p['created_at'] ?>"><?= tgl($p['created_at'], true) ?></td><td><?= tgl($p['paid_at'], true) ?></td>
      <td><?php if ($p['payment_status'] === 'pending'): ?><?= form_open("admin/payments/{$p['id']}/verify", ['data-confirm' => 'Verifikasi manual pembayaran ini?']) ?><button class="btn btn-sm btn-success">Verifikasi</button><?= form_close() ?><?php endif ?></td></tr>
  <?php endforeach ?></tbody>
</table>
</div></div>
<?= $this->endSection() ?>
