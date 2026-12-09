<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
use App\Models\MahasiswaModel;

$action = $mhs ? site_url("siakad/{$mhs['id']}/update") : site_url('siakad/store');
$val    = static fn (string $f) => (string) old($f, $mhs[$f] ?? '');
?>
<h2><?= esc($title) ?></h2>
<div class="card shadow-sm" style="max-width: 640px">
    <div class="card-body">
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="nim">NIM</label>
                <input id="nim" name="nim" value="<?= esc($val('nim')) ?>" class="form-control" maxlength="10" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="nama">Nama Lengkap</label>
                <input id="nama" name="nama" value="<?= esc($val('nama')) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input id="email" type="email" name="email" value="<?= esc($val('email')) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="prodi">Program Studi</label>
                <select id="prodi" name="prodi" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach (MahasiswaModel::PRODI as $p): ?>
                        <option <?= $val('prodi') === $p ? 'selected' : '' ?>><?= esc($p) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label" for="angkatan">Angkatan</label>
                    <input id="angkatan" type="number" name="angkatan" value="<?= esc($val('angkatan')) ?>" class="form-control" required>
                </div>
                <div class="col mb-3">
                    <label class="form-label" for="ipk">IPK</label>
                    <input id="ipk" type="number" step="0.01" min="0" max="4" name="ipk" value="<?= esc($val('ipk')) ?>" class="form-control" required>
                </div>
            </div>
            <button class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('siakad') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
