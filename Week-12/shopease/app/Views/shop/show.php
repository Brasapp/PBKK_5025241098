<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= url_to('home') ?>">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= url_to('products') ?>">Produk</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($p['name']) ?></li>
        </ol>
    </nav>
    <div class="row g-5">
        <div class="col-md-5"><div class="product-thumb rounded-3" style="height: 320px; font-size: 8rem"><i class="bi <?= esc($p['icon']) ?>"></i></div></div>
        <div class="col-md-7">
            <span class="badge text-bg-light"><?= esc($p['category_name']) ?></span>
            <h1 class="fw-bold mt-2"><?= esc($p['name']) ?></h1>
            <p class="<?= (int) $p['stock'] > 0 ? 'text-muted' : 'text-danger fw-semibold' ?>"><?= (int) $p['stock'] > 0 ? 'Stok tersedia: ' . (int) $p['stock'] : 'Stok habis' ?></p>
            <p class="display-6 fw-bold text-brand mb-0"><?= rupiah($p['price']) ?></p>
            <?php if (! empty($p['old_price'])): ?><p class="price-old fs-6"><?= rupiah($p['old_price']) ?></p><?php endif ?>
            <p class="mt-3"><?= nl2br(esc($p['description'] ?? '')) ?></p>
            <a href="<?= url_to('products') ?>" class="btn btn-outline-dark">&larr; Kembali ke produk</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
