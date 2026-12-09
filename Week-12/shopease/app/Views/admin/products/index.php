<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Produk</h1>
    <a href="<?= url_to('admin.products.new') ?>" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
</div>
<form class="row g-2 mb-3" method="get" action="<?= url_to('admin.products') ?>">
    <div class="col-md-6"><input type="search" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari nama produk..." aria-label="Cari produk"></div>
    <div class="col-md-4">
        <select name="category" class="form-select" aria-label="Filter kategori">
            <option value="">Semua kategori</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $categoryId === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Produk</th><th>Kategori</th><th class="text-end">Harga</th><th class="text-end">Stok</th><th class="text-center">Unggulan</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php if ($products === []): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Produk tidak ditemukan.</td></tr>
            <?php endif ?>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= esc($p['name']) ?></td>
                    <td><?= esc($p['category_name']) ?></td>
                    <td class="text-end"><?= rupiah($p['price']) ?></td>
                    <td class="text-end <?= (int) $p['stock'] === 0 ? 'text-danger fw-semibold' : '' ?>"><?= (int) $p['stock'] ?></td>
                    <td class="text-center"><?= $p['is_featured'] ? '<i class="bi bi-star-fill text-warning" aria-label="Ya"></i>' : '' ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= url_to('admin.products.edit', $p['id']) ?>" class="btn btn-sm btn-outline-primary">Ubah</a>
                        <form action="<?= url_to('admin.products.delete', $p['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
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
<div class="mt-3"><?= $pager->links('default', 'default_full') ?></div>
<?= $this->endSection() ?>
