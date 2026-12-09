<div class="table-responsive">
<table class="table align-middle <?= ($dt ?? false) ? 'datatable' : '' ?>">
  <thead><tr><th>Kode</th><th>Acara</th><th>Tanggal Acara</th><th>Total</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($bookings as $b): ?>
    <tr>
      <td><code><?= esc($b['booking_code']) ?></code></td>
      <td><?= esc($b['event_name']) ?></td>
      <td><?= tgl($b['event_date']) ?></td>
      <td><?= rupiah($b['total_amount']) ?></td>
      <td><?= status_badge($b['status']) ?></td>
      <td><a class="btn btn-sm btn-outline-primary" href="<?= site_url('customer/bookings/' . $b['booking_code']) ?>">Detail</a></td>
    </tr>
  <?php endforeach ?>
  </tbody>
</table>
</div>
<?php if (! $bookings): ?><p class="text-muted mb-0">Belum ada pemesanan. <a href="<?= site_url('events') ?>">Cari acara</a></p><?php endif ?>
