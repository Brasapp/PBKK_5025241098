<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Admin ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/shopease.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<?php $path = trim(service('request')->getUri()->getPath(), '/'); ?>
<div class="d-flex min-vh-100">
    <!-- Sidebar -->
    <nav class="admin-sidebar d-flex flex-column flex-shrink-0 p-3 text-white" aria-label="Menu admin">
        <a href="<?= url_to('admin') ?>" class="fs-5 fw-bold text-white text-decoration-none mb-3"><i class="bi bi-bag-check-fill text-brand"></i> ShopEase <small class="fw-normal opacity-75">Admin</small></a>
        <ul class="nav nav-pills flex-column mb-auto">
            <li><a href="<?= url_to('admin') ?>" class="nav-link text-white <?= $path === 'admin' ? 'active' : '' ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li><a href="<?= url_to('admin.products') ?>" class="nav-link text-white <?= str_starts_with($path, 'admin/products') ? 'active' : '' ?>"><i class="bi bi-box-seam me-2"></i>Produk</a></li>
            <li><a href="<?= url_to('admin.categories') ?>" class="nav-link text-white <?= str_starts_with($path, 'admin/categories') ? 'active' : '' ?>"><i class="bi bi-tags me-2"></i>Kategori</a></li>
        </ul>
        <hr>
        <a href="<?= url_to('home') ?>" class="text-white-50 small text-decoration-none mb-2"><i class="bi bi-shop"></i> Lihat toko</a>
        <div class="small mb-2"><i class="bi bi-person-circle"></i> <?= esc(session('user')['name'] ?? '') ?></div>
        <form action="<?= url_to('logout') ?>" method="post">
            <?= csrf_field() ?>
            <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right"></i> Logout</button>
        </form>
    </nav>

    <main class="flex-grow-1 p-4 overflow-auto">
        <?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $type): ?>
            <?php if (session($key)): ?><div class="alert alert-<?= $type ?>" role="alert"><?= esc(session($key)) ?></div><?php endif ?>
        <?php endforeach ?>
        <?php if (session('errors')): ?>
            <div class="alert alert-danger" role="alert">
                <strong>Periksa kembali isian Anda:</strong>
                <ul class="mb-0"><?php foreach ((array) session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul>
            </div>
        <?php endif ?>
        <?= $this->renderSection('content') ?>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
