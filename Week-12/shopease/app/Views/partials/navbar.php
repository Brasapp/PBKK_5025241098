<?php $path = trim(service('request')->getUri()->getPath(), '/'); ?>
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="<?= url_to('home') ?>"><i class="bi bi-bag-check-fill text-brand"></i> Shop<span class="text-brand">Ease</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link <?= $path === '' ? 'active fw-semibold' : '' ?>" href="<?= url_to('home') ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link <?= str_starts_with($path, 'products') ? 'active fw-semibold' : '' ?>" href="<?= url_to('products') ?>">Produk</a></li>
                <li class="nav-item"><a class="nav-link <?= $path === 'about' ? 'active fw-semibold' : '' ?>" href="<?= url_to('about') ?>">Tentang Kami</a></li>
            </ul>
            <div class="d-flex gap-2 ms-lg-3">
                <?php if ($user = session('user')): ?>
                    <?php if ($user['role'] === 'admin'): ?>
                        <a href="<?= url_to('admin') ?>" class="btn btn-dark btn-sm"><i class="bi bi-speedometer2"></i> Admin</a>
                    <?php endif ?>
                    <a href="<?= url_to('account') ?>" class="btn btn-outline-dark btn-sm"><i class="bi bi-person-circle"></i> <?= esc($user['name']) ?></a>
                    <form action="<?= url_to('logout') ?>" method="post" class="m-0">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-light border"><i class="bi bi-box-arrow-right"></i> Logout</button>
                    </form>
                <?php else: ?>
                    <a href="<?= url_to('login') ?>" class="btn btn-outline-dark btn-sm">Masuk</a>
                    <a href="<?= url_to('register') ?>" class="btn btn-brand btn-sm">Daftar</a>
                <?php endif ?>
            </div>
        </div>
    </div>
</nav>
