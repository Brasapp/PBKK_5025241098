<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\ProdukModel;

$action = $p ? site_url("toko/kelola/{$p['id']}/update") : site_url('toko/kelola/store');
$val    = static fn (string $f) => (string) old($f, $p[$f] ?? '');
?>
<h2><?= esc($title) ?></h2>
<div class="card shadow-sm" style="max-width: 640px">
    <div class="card-body">
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="nama">Nama Produk</label>
                <input id="nama" name="nama" value="<?= esc($val('nama')) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="kategori">Kategori</label>
                <select id="kategori" name="kategori" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach (ProdukModel::KATEGORI as $k): ?>
                        <option <?= $val('kategori') === $k ? 'selected' : '' ?>><?= esc($k) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label" for="harga">Harga (Rp)</label>
                    <input id="harga" type="number" min="1" name="harga" value="<?= esc($val('harga')) ?>" class="form-control" required>
                </div>
                <div class="col mb-3">
                    <label class="form-label" for="stok">Stok</label>
                    <input id="stok" type="number" min="0" name="stok" value="<?= esc($val('stok')) ?>" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control"><?= esc($val('deskripsi')) ?></textarea>
            </div>
            <button class="btn btn-success">Simpan</button>
            <a href="<?= site_url('toko/kelola') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
