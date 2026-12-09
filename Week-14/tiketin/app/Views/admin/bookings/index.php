<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-3">Pemesanan</h1>
<div class="mb-3">
  <?php foreach (['' => 'Semua', 'pending' => 'Pending', 'paid' => 'Paid', 'expired' => 'Expired', 'cancelled' => 'Cancelled'] as $k => $l): ?>
    <a class="btn btn-sm <?= $status == $k ? 'btn-primary' : 'btn-outline-primary' ?>" href="?status=<?= $k ?>"><?= $l ?></a>
  <?php endforeach ?>
</div>
<div class="card card-body"><div class="table-responsive">
<table class="table align-middle datatable">
  <thead><tr><th>Kode</th><th>Acara</th><th>Pemesan</th><th>Total</th><th>Status</th><th>Tanggal</th><th>Batas bayar</th></tr></thead>
  <tbody><?php foreach ($bookings as $b): ?>
    <tr><td><a href="<?= site_url('admin/bookings/' . $b['booking_code']) ?>"><?= esc($b['booking_code']) ?></a></td><td><?= esc($b['event_name']) ?></td>
      <td><?= esc($b['customer_name']) ?><br><span class="small text-muted"><?= esc($b['customer_email']) ?></span></td>
      <td><?= rupiah($b['total_amount']) ?></td><td><?= status_badge($b['status']) ?></td>
      <td data-order="<?= $b['booking_date'] ?>"><?= tgl($b['booking_date'], true) ?></td><td><?= tgl($b['expired_at'], true) ?></td></tr>
  <?php endforeach ?></tbody>
</table>
</div></div>
<?= $this->endSection() ?>
