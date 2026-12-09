<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 fw-bold mb-0">Dashboard Petugas</h1>
  <a class="btn btn-accent" href="<?= site_url('admin/checkin') ?>"><i class="bi bi-qr-code-scan"></i> Mulai Scan</a>
</div>
<div class="row g-4">
  <div class="col-lg-6"><div class="card card-body">
    <h2 class="h6 fw-semibold">Acara yang ditugaskan</h2>
    <ul class="list-group list-group-flush">
      <?php foreach ($events as $e): ?><li class="list-group-item"><?= esc($e['event_name']) ?> <span class="text-muted small">· <?= tgl($e['event_date']) ?></span></li><?php endforeach ?>
      <?php if (! $events): ?><li class="list-group-item text-muted">Belum ada penugasan.</li><?php endif ?>
    </ul>
  </div></div>
  <div class="col-lg-6"><div class="card card-body">
    <h2 class="h6 fw-semibold">Scan terakhir Anda</h2>
    <ul class="list-group list-group-flush small">
      <?php foreach ($recent as $r): ?><li class="list-group-item d-flex justify-content-between"><span><?= esc($r['ticket_code']) ?> · <?= esc($r['attendee_name']) ?></span><span><?= status_badge($r['status']) ?></span></li><?php endforeach ?>
    </ul>
  </div></div>
</div>
<?= $this->endSection() ?>
