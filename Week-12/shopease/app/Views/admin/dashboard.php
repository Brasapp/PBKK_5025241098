<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-4">Dashboard</h1>
<div class="row g-3 mb-4">
    <?php foreach ([
        ['Total Produk', $stats['products'], 'bi-box-seam', 'admin.products'],
        ['Kategori', $stats['categories'], 'bi-tags', 'admin.categories'],
        ['Stok Habis', $stats['outOfStock'], 'bi-exclamation-triangle', 'admin.products'],
        ['Pelanggan', $stats['customers'], 'bi-people', null],
    ] as [$label, $value, $icon, $route]): ?>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi <?= $icon ?> fs-2 text-brand"></i>
                    <div>
                        <div class="text-muted small"><?= $label ?></div>
                        <div class="fs-3 fw-bold"><?= (int) $value ?></div>
                    </div>
                    <?php if ($route): ?><a href="<?= url_to($route) ?>" class="stretched-link" aria-label="<?= $label ?>"></a><?php endif ?>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Produk Terbaru</div>
    <ul class="list-group list-group-flush">
        <?php if ($latest === []): ?>
            <li class="list-group-item text-muted">Belum ada produk.</li>
        <?php endif ?>
        <?php foreach ($latest as $p): ?>
            <li class="list-group-item d-flex justify-content-between">
                <span><?= esc($p['name']) ?> <small class="text-muted">· <?= esc($p['category_name']) ?></small></span>
                <span class="fw-semibold"><?= rupiah($p['price']) ?></span>
            </li>
        <?php endforeach ?>
    </ul>
</div>
<?= $this->endSection() ?>
