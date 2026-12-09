<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Kategori</h1>
    <a href="<?= url_to('admin.categories.new') ?>" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Kategori</th><th>Deskripsi</th><th class="text-center">Produk</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php if ($categories === []): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
            <?php endif ?>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td><i class="bi <?= esc($c['icon']) ?> text-brand me-1"></i> <?= esc($c['name']) ?></td>
                    <td class="text-muted small"><?= esc($c['description'] ?? '') ?></td>
                    <td class="text-center"><?= (int) $c['product_count'] ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= url_to('admin.categories.edit', $c['id']) ?>" class="btn btn-sm btn-outline-primary">Ubah</a>
                        <form action="<?= url_to('admin.categories.delete', $c['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" <?= (int) $c['product_count'] > 0 ? 'title="Masih memiliki produk"' : '' ?>>Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
