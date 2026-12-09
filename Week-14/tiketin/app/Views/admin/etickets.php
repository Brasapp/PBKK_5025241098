<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-3">E-Tickets</h1>
<div class="card card-body"><div class="table-responsive">
<table class="table align-middle datatable">
  <thead><tr><th>Kode Tiket</th><th>Peserta</th><th>Acara</th><th>Kategori</th><th>Booking</th><th>Status</th><th>Terbit</th></tr></thead>
  <tbody><?php foreach ($tickets as $t): ?>
    <tr><td><code><?= esc($t['ticket_code']) ?></code></td><td><?= esc($t['attendee_name']) ?><br><span class="small text-muted"><?= esc($t['attendee_email']) ?></span></td>
      <td><?= esc($t['event_name']) ?></td><td><?= esc($t['ticket_name']) ?></td>
      <td><a href="<?= site_url('admin/bookings/' . $t['booking_code']) ?>"><?= esc($t['booking_code']) ?></a></td>
      <td><?= status_badge($t['status']) ?></td><td><?= tgl($t['issued_at'], true) ?></td></tr>
  <?php endforeach ?></tbody>
</table>
</div></div>
<?= $this->endSection() ?>
