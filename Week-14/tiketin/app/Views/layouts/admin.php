<?php
$u    = session('user');
$path = '/' . service('request')->getUri()->getPath();
$menu = [
    ['admin/dashboard', 'speedometer2', 'Dashboard', ['admin', 'organizer', 'officer']],
    ['admin/users', 'people', 'Pengguna', ['admin']],
    ['admin/categories', 'tags', 'Kategori Acara', ['admin']],
    ['admin/events', 'calendar-event', 'Acara & Tiket', ['admin', 'organizer']],
    ['admin/bookings', 'receipt', 'Pemesanan', ['admin', 'organizer']],
    ['admin/payments', 'credit-card', 'Pembayaran', ['admin', 'organizer']],
    ['admin/etickets', 'ticket-perforated', 'E-Tickets', ['admin', 'organizer']],
    ['admin/checkin', 'qr-code-scan', 'Check-in', ['admin', 'organizer', 'officer']],
    ['admin/reports', 'file-earmark-bar-graph', 'Laporan', ['admin', 'organizer']],
];
?>
<!doctype html>
<html lang="id">
<head><?= $this->include('partials/head') ?></head>
<body>
<div class="d-lg-flex">
  <aside class="sidebar p-3 text-white">
    <a class="d-block text-white text-decoration-none fs-4 brand mb-1" href="<?= site_url('/') ?>"><i class="bi bi-ticket-perforated"></i> TIKET<span>IN</span></a>
    <div class="small text-white-50 mb-3"><?= esc($u['name']) ?> · <span class="text-capitalize"><?= esc($u['role']) ?></span></div>
    <nav class="nav flex-column gap-1">
      <?php foreach ($menu as [$href, $icon, $label, $roles]): if (! in_array($u['role'], $roles, true)) continue; ?>
        <a class="nav-link <?= str_starts_with($path, '/' . $href) ? 'active' : '' ?>" href="<?= site_url($href) ?>"><i class="bi bi-<?= $icon ?> me-2"></i><?= $label ?></a>
      <?php endforeach ?>
      <?= form_open('logout', ['class' => 'mt-3']) ?><button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right"></i> Logout</button><?= form_close() ?>
    </nav>
  </aside>
  <main class="flex-grow-1 p-3 p-lg-4" style="min-width:0">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
  </main>
</div>
<?= $this->include('partials/scripts') ?>
<?= $this->renderSection('scripts') ?>
</body>
</html>
