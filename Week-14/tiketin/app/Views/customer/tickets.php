<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-3">Tiket Saya</h1>
<div class="row g-4">
<?php foreach ($tickets as $t): ?>
  <div class="col-md-6">
    <div class="card card-body d-flex flex-row gap-3 align-items-center">
      <?php if ($t['qr']): ?>
        <img class="ticket-qr" src="<?= $t['qr'] ?>" alt="QR Code tiket <?= esc($t['ticket_code']) ?>">
      <?php else: ?>
        <div class="ticket-qr d-flex align-items-center justify-content-center text-muted border rounded">QR tidak aktif</div>
      <?php endif ?>
      <div>
        <div class="fw-semibold"><?= esc($t['event_name']) ?></div>
        <div class="small text-muted"><?= tgl($t['event_date']) ?> <?= substr($t['start_time'], 0, 5) ?> · <?= esc($t['venue']) ?></div>
        <div class="small"><?= esc($t['ticket_name']) ?> · <?= esc($t['attendee_name']) ?></div>
        <div class="small"><code><?= esc($t['ticket_code']) ?></code> <?= status_badge($t['status']) ?></div>
        <a class="btn btn-sm btn-outline-primary mt-2" href="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>"><i class="bi bi-download"></i> Unduh PDF</a>
      </div>
    </div>
  </div>
<?php endforeach ?>
<?php if (! $tickets): ?><p class="text-muted">Belum ada e-ticket. Tiket terbit otomatis setelah pembayaran terverifikasi.</p><?php endif ?>
</div>
<?= $this->endSection() ?>
