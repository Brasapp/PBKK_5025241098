<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Kelola Produk</h2>
    <a href="<?= site_url('toko/kelola/create') ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Nama</th><th>Kategori</th><th class="text-end">Harga</th><th class="text-end">Stok</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php if ($produk === []): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada produk.</td></tr>
            <?php endif ?>
            <?php foreach ($produk as $p): ?>
                <tr>
                    <td><?= esc($p['nama']) ?></td>
                    <td><?= esc($p['kategori']) ?></td>
                    <td class="text-end">Rp <?= number_format((int) $p['harga'], 0, ',', '.') ?></td>
                    <td class="text-end"><?= (int) $p['stok'] ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= site_url("toko/kelola/{$p['id']}/edit") ?>" class="btn btn-sm btn-outline-primary">Ubah</a>
                        <form action="<?= site_url("toko/kelola/{$p['id']}/delete") ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
