<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$action = $product ? url_to('admin.products.update', $product['id']) : url_to('admin.products');
$val    = static fn (string $f) => (string) old($f, $product[$f] ?? '');
$err    = (array) session('errors');
$field  = static fn (string $f) => isset($err[$f]) ? 'is-invalid' : '';
$featured = old('is_featured', $product['is_featured'] ?? '0');
?>
<h1 class="h3 fw-bold mb-3"><?= esc($title) ?></h1>
<?php if ($categories === []): ?>
    <div class="alert alert-warning">Belum ada kategori. <a href="<?= url_to('admin.categories.new') ?>">Buat kategori</a> terlebih dahulu.</div>
<?php endif ?>
<div class="card border-0 shadow-sm" style="max-width: 760px">
    <div class="card-body">
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label for="name" class="form-label">Nama Produk *</label>
                    <input id="name" name="name" value="<?= esc($val('name')) ?>" class="form-control <?= $field('name') ?>" maxlength="120" required>
                    <div class="invalid-feedback"><?= esc($err['name'] ?? '') ?></div>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="category_id" class="form-label">Kategori *</label>
                    <select id="category_id" name="category_id" class="form-select <?= $field('category_id') ?>" required>
                        <option value="">-- Pilih --</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $val('category_id') === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                        <?php endforeach ?>
                    </select>
                    <div class="invalid-feedback"><?= esc($err['category_id'] ?? '') ?></div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="price" class="form-label">Harga (Rp) *</label>
                    <input id="price" type="number" min="1" name="price" value="<?= esc($val('price')) ?>" class="form-control <?= $field('price') ?>" required>
                    <div class="invalid-feedback"><?= esc($err['price'] ?? '') ?></div>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="old_price" class="form-label">Harga Coret (Rp)</label>
                    <input id="old_price" type="number" min="1" name="old_price" value="<?= esc($val('old_price')) ?>" class="form-control <?= $field('old_price') ?>">
                    <div class="invalid-feedback"><?= esc($err['old_price'] ?? '') ?></div>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="stock" class="form-label">Stok *</label>
                    <input id="stock" type="number" min="0" name="stock" value="<?= esc($val('stock')) ?>" class="form-control <?= $field('stock') ?>" required>
                    <div class="invalid-feedback"><?= esc($err['stock'] ?? '') ?></div>
                </div>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="4" class="form-control <?= $field('description') ?>"><?= esc($val('description')) ?></textarea>
                <div class="invalid-feedback"><?= esc($err['description'] ?? '') ?></div>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" <?= (string) $featured === '1' ? 'checked' : '' ?>>
                <label class="form-check-label" for="is_featured">Tampilkan sebagai produk unggulan di landing page</label>
            </div>
            <button class="btn btn-brand">Simpan</button>
            <a href="<?= url_to('admin.products') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
