<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<a href="<?= site_url('toko') ?>" class="btn btn-link px-0 mb-2">&larr; Kembali ke katalog</a>
<div class="card shadow-sm">
    <div class="card-body">
        <span class="badge text-bg-light mb-2"><?= esc($p['kategori']) ?></span>
        <h2><?= esc($p['nama']) ?></h2>
        <p class="fs-3 fw-bold text-success">Rp <?= number_format((int) $p['harga'], 0, ',', '.') ?></p>
        <p><?= nl2br(esc($p['deskripsi'] ?? '')) ?></p>
        <p class="<?= (int) $p['stok'] > 0 ? '' : 'text-danger fw-bold' ?>"><?= (int) $p['stok'] > 0 ? 'Stok tersedia: ' . (int) $p['stok'] : 'Stok habis' ?></p>
    </div>
</div>
<?= $this->endSection() ?>
