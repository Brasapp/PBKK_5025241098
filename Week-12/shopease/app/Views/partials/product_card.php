<div class="card h-100 border-0 shadow-sm">
    <div class="product-thumb rounded-top"><i class="bi <?= esc($p['icon']) ?>"></i></div>
    <div class="card-body d-flex flex-column">
        <small class="text-muted"><?= esc($p['category_name']) ?></small>
        <h3 class="h6 card-title mt-1"><?= esc($p['name']) ?></h3>
        <div class="mb-2">
            <span class="fw-bold text-brand"><?= rupiah($p['price']) ?></span>
            <?php if (! empty($p['old_price'])): ?><span class="price-old ms-1"><?= rupiah($p['old_price']) ?></span><?php endif ?>
        </div>
        <small class="mb-3 <?= (int) $p['stock'] > 0 ? 'text-muted' : 'text-danger fw-semibold' ?>"><?= (int) $p['stock'] > 0 ? 'Stok ' . (int) $p['stock'] : 'Stok habis' ?></small>
        <a href="<?= url_to('product', $p['slug']) ?>" class="btn btn-outline-dark btn-sm mt-auto">Lihat Detail</a>
    </div>
</div>
