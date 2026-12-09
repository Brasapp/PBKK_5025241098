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
        </div>
    </div>
</nav>
