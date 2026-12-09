<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$action = $category ? url_to('admin.categories.update', $category['id']) : url_to('admin.categories');
$val    = static fn (string $f) => (string) old($f, $category[$f] ?? '');
$err    = (array) session('errors');
?>
<h1 class="h3 fw-bold mb-3"><?= esc($title) ?></h1>
<div class="card border-0 shadow-sm" style="max-width: 640px">
    <div class="card-body">
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="name" class="form-label">Nama Kategori *</label>
                <input id="name" name="name" value="<?= esc($val('name')) ?>" class="form-control <?= isset($err['name']) ? 'is-invalid' : '' ?>" maxlength="60" required>
                <div class="invalid-feedback"><?= esc($err['name'] ?? '') ?></div>
            </div>
            <div class="mb-3">
                <label for="icon" class="form-label">Ikon (Bootstrap Icons)</label>
                <input id="icon" name="icon" value="<?= esc($val('icon')) ?>" class="form-control <?= isset($err['icon']) ? 'is-invalid' : '' ?>" placeholder="bi-tag">
                <div class="invalid-feedback"><?= esc($err['icon'] ?? '') ?></div>
                <div class="form-text">Contoh: bi-phone, bi-bag-heart. Kosongkan untuk ikon default.</div>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="3" maxlength="255" class="form-control <?= isset($err['description']) ? 'is-invalid' : '' ?>"><?= esc($val('description')) ?></textarea>
                <div class="invalid-feedback"><?= esc($err['description'] ?? '') ?></div>
            </div>
            <button class="btn btn-brand">Simpan</button>
            <a href="<?= url_to('admin.categories') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
