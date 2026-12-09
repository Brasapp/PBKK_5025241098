<?php $u = session('user'); ?>
<!doctype html>
<html lang="id">
<head><?= $this->include('partials/head') ?></head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark navbar-tk sticky-top">
  <div class="container">
    <a class="navbar-brand brand" href="<?= site_url('/') ?>"><i class="bi bi-ticket-perforated"></i> TIKET<span>IN</span></a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('events') ?>">Jelajahi Acara</a></li>
        <?php if ($u): ?>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('customer/bookings') ?>">Pesanan Saya</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('customer/tickets') ?>">Tiket Saya</a></li>
        <?php endif ?>
      </ul>
      <ul class="navbar-nav">
        <?php if ($u): ?>
          <?php if ($u['role'] !== 'customer'): ?>
            <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/dashboard') ?>"><i class="bi bi-speedometer2"></i> Panel</a></li>
          <?php endif ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="bi bi-person-circle"></i> <?= esc($u['name']) ?></a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= site_url('customer/dashboard') ?>">Dashboard</a></li>
              <li><a class="dropdown-item" href="<?= site_url('customer/profile') ?>">Profil</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><?= form_open('logout') ?><button class="dropdown-item">Logout</button><?= form_close() ?></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('login') ?>">Masuk</a></li>
          <li class="nav-item"><a class="btn btn-accent btn-sm ms-lg-2 mt-1" href="<?= site_url('register') ?>">Daftar</a></li>
        <?php endif ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container py-4 flex-grow-1">
  <?= $this->include('partials/flash') ?>
  <?= $this->renderSection('content') ?>
</main>
<footer class="py-4 text-center text-muted small">© <?= date('Y') ?> TIKETIN — Online Ticket Booking &amp; Management System</footer>
<?= $this->include('partials/scripts') ?>
<?= $this->renderSection('scripts') ?>
</body>
</html>
