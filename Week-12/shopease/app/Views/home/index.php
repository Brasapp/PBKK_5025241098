<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Hero -->
<section class="hero py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="hero-badge mb-3"><i class="bi bi-lightning-charge-fill text-brand"></i> Gratis ongkir se-Indonesia</span>
                <h1 class="display-4 fw-bold">Belanja Mudah,<br><span class="text-brand">Harga Ramah.</span></h1>
                <p class="lead text-secondary">Temukan ribuan produk fashion, elektronik, kebutuhan rumah, dan kecantikan dengan promo setiap hari.</p>
                <a href="<?= url_to('products') ?>" class="btn btn-brand btn-lg me-2">Belanja Sekarang</a>
                <a href="#kategori" class="btn btn-outline-dark btn-lg">Lihat Kategori</a>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <i class="bi bi-cart4 hero-art" aria-hidden="true"></i>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan -->
<section class="py-4 border-bottom">
    <div class="container">
        <div class="row text-center g-3">
            <div class="col-6 col-md-3"><i class="bi bi-truck fs-3 text-brand"></i><div class="fw-semibold">Pengiriman Cepat</div></div>
            <div class="col-6 col-md-3"><i class="bi bi-shield-check fs-3 text-brand"></i><div class="fw-semibold">Pembayaran Aman</div></div>
            <div class="col-6 col-md-3"><i class="bi bi-arrow-repeat fs-3 text-brand"></i><div class="fw-semibold">Retur 7 Hari</div></div>
            <div class="col-6 col-md-3"><i class="bi bi-headset fs-3 text-brand"></i><div class="fw-semibold">CS 24/7</div></div>
        </div>
    </div>
</section>

<!-- Kategori -->
<section id="kategori" class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-4">Kategori Populer</h2>
        <?php if ($categories === []): ?>
            <p class="text-muted">Kategori belum tersedia.</p>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($categories as $c): ?>
                    <div class="col-6 col-md-3">
                        <a href="<?= url_to('products') ?>?category=<?= esc($c['slug'], 'url') ?>" class="card category-card text-center text-decoration-none text-reset h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <i class="bi <?= esc($c['icon']) ?> category-icon"></i>
                                <div class="fw-semibold mt-2"><?= esc($c['name']) ?></div>
                                <small class="text-muted"><?= (int) $c['product_count'] ?> produk</small>
                            </div>
                        </a>
                    </div>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </div>
</section>

<!-- Produk unggulan -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <h2 class="fw-bold mb-0">Produk Unggulan</h2>
            <a href="<?= url_to('products') ?>" class="text-brand fw-semibold text-decoration-none">Lihat semua &rarr;</a>
        </div>
        <?php if ($featured === []): ?>
            <p class="text-muted">Belum ada produk unggulan saat ini.</p>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <?php foreach ($featured as $p): ?>
                    <div class="col"><?= view('partials/product_card', ['p' => $p]) ?></div>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </div>
</section>

<!-- Promo -->
<section class="py-5">
    <div class="container">
        <div class="promo p-4 p-lg-5 d-lg-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold">Diskon hingga <span class="text-brand">50%</span> untuk pengguna baru</h2>
                <p class="mb-lg-0">Gunakan kode <strong>EASE50</strong> saat checkout pertama kamu.</p>
            </div>
            <a href="<?= url_to('products') ?>" class="btn btn-brand btn-lg">Klaim Promo</a>
        </div>
    </div>
</section>

<!-- Testimoni -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold mb-4 text-center">Kata Pelanggan Kami</h2>
        <div class="row g-4">
            <?php foreach ($testimonials as $t): ?>
                <div class="col-md-4">
                    <figure class="card h-100 border-0 shadow-sm p-4 mb-0">
                        <blockquote class="mb-3"><i class="bi bi-quote fs-2 text-brand"></i> <?= esc($t['text']) ?></blockquote>
                        <figcaption class="fw-semibold">— <?= esc($t['name']) ?></figcaption>
                    </figure>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
