<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-5">
    <h1 class="fw-bold mb-4">Semua Produk</h1>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= url_to('products') ?>" class="btn btn-sm <?= empty($active) ? 'btn-brand' : 'btn-outline-secondary' ?>">Semua</a>
        <?php foreach ($categories as $c): ?>
            <a href="<?= url_to('products') ?>?category=<?= esc($c['slug'], 'url') ?>" class="btn btn-sm <?= $active === $c['slug'] ? 'btn-brand' : 'btn-outline-secondary' ?>"><?= esc($c['name']) ?></a>
        <?php endforeach ?>
    </div>
    <?php if ($products === []): ?>
        <div class="alert alert-light border">Belum ada produk pada kategori ini.</div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            <?php foreach ($products as $p): ?>
                <div class="col"><?= view('partials/product_card', ['p' => $p]) ?></div>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
