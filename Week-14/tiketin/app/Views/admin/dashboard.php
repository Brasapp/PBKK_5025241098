<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-3">Dashboard</h1>
<div class="row g-3 mb-4">
  <?php foreach ([
      ['Acara', $stats['events']], ['Tiket terjual', $stats['sold']], ['Tiket tersedia', $stats['available']],
      ['Transaksi lunas', $stats['transactions']], ['Pendapatan', rupiah($stats['revenue'])],
      ['Check-in', $stats['checked_in'] . ' / ' . $stats['issued']],
  ] as [$label, $value]): ?>
    <div class="col-6 col-xl-2"><div class="card card-body stat"><div class="text-muted small"><?= $label ?></div><div class="value"><?= $value ?></div></div></div>
  <?php endforeach ?>
</div>
<div class="row g-4">
  <div class="col-xl-8"><div class="card card-body"><h2 class="h6 fw-semibold">Pendapatan 14 hari terakhir</h2><canvas id="salesChart" height="110"></canvas></div></div>
  <div class="col-xl-4"><div class="card card-body">
    <h2 class="h6 fw-semibold">Acara Populer</h2>
    <?php foreach ($popular as $p): $pct = $p['quota'] ? round($p['sold'] / $p['quota'] * 100) : 0; ?>
      <div class="small mb-2"><?= esc($p['event_name']) ?> <span class="text-muted">(<?= (int) $p['sold'] ?>/<?= (int) $p['quota'] ?>)</span>
        <div class="progress" role="progressbar" aria-label="Terjual <?= $pct ?>%" style="height:6px"><div class="progress-bar bg-warning" style="width:<?= $pct ?>%"></div></div></div>
    <?php endforeach ?>
  </div></div>
  <div class="col-12"><div class="card card-body">
    <h2 class="h6 fw-semibold">Transaksi Terbaru</h2>
    <div class="table-responsive"><table class="table table-sm">
      <thead><tr><th>Kode</th><th>Acara</th><th>Pemesan</th><th>Total</th><th>Status</th><th>Waktu</th></tr></thead>
      <tbody><?php foreach ($recent as $b): ?>
        <tr><td><a href="<?= site_url('admin/bookings/' . $b['booking_code']) ?>"><?= esc($b['booking_code']) ?></a></td><td><?= esc($b['event_name']) ?></td><td><?= esc($b['customer_name']) ?></td><td><?= rupiah($b['total_amount']) ?></td><td><?= status_badge($b['status']) ?></td><td><?= tgl($b['booking_date'], true) ?></td></tr>
      <?php endforeach ?></tbody>
    </table></div>
  </div></div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
<script>
  new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: { labels: <?= json_encode(array_map(static fn ($d) => date('d/m', strtotime($d)), array_keys($chart))) ?>,
            datasets: [{ label: 'Pendapatan (Rp)', data: <?= json_encode(array_values($chart)) ?>, backgroundColor: '#2563EB', borderRadius: 4 }] },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
  });
</script>
<?= $this->endSection() ?>
