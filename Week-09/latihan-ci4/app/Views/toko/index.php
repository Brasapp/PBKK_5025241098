<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php use App\Models\ProdukModel; ?>
<h2 class="mb-3">Katalog Produk</h2>
<form class="row g-2 mb-4" method="get" action="<?= site_url('toko') ?>">
    <div class="col-md-6"><input type="search" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari produk..." aria-label="Cari produk"></div>
    <div class="col-md-4">
        <select name="kategori" class="form-select" aria-label="Kategori">
            <option value="">Semua kategori</option>
            <?php foreach (ProdukModel::KATEGORI as $k): ?>
                <option <?= $kategori === $k ? 'selected' : '' ?>><?= esc($k) ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-success w-100">Filter</button></div>
</form>
<?php if ($produk === []): ?>
    <div class="alert alert-info">Produk tidak ditemukan.</div>
<?php endif ?>
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
    <?php foreach ($produk as $p): ?>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <span class="badge text-bg-light align-self-start mb-2"><?= esc($p['kategori']) ?></span>
                    <h5 class="card-title"><?= esc($p['nama']) ?></h5>
                    <p class="fs-5 fw-bold text-success mb-1">Rp <?= number_format((int) $p['harga'], 0, ',', '.') ?></p>
                    <p class="small <?= (int) $p['stok'] > 0 ? 'text-muted' : 'text-danger' ?>"><?= (int) $p['stok'] > 0 ? 'Stok: ' . (int) $p['stok'] : 'Stok habis' ?></p>
                    <a href="<?= site_url('toko/produk/' . $p['id']) ?>" class="btn btn-outline-success mt-auto">Detail</a>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
