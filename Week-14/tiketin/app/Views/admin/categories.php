<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-3">Kategori Acara</h1>
<div class="card card-body mb-4">
  <?= form_open('admin/categories', ['class' => 'row g-2']) ?>
    <div class="col-md-4"><input name="category_name" class="form-control" placeholder="Nama kategori" required aria-label="Nama kategori"></div>
    <div class="col-md-6"><input name="description" class="form-control" placeholder="Deskripsi" aria-label="Deskripsi"></div>
    <div class="col-md-2 d-grid"><button class="btn btn-primary">Tambah</button></div>
  <?= form_close() ?>
</div>
<div class="card card-body">
  <?php foreach ($categories as $c): ?>
    <div class="d-flex gap-2 border-bottom py-2">
      <?= form_open("admin/categories/{$c['id']}", ['class' => 'd-flex gap-2 flex-grow-1']) ?>
        <input type="hidden" name="_method" value="PUT">
        <input name="category_name" class="form-control" value="<?= esc($c['category_name']) ?>" required aria-label="Nama">
        <input name="description" class="form-control" value="<?= esc($c['description']) ?>" aria-label="Deskripsi">
        <button class="btn btn-outline-primary">Simpan</button>
      <?= form_close() ?>
      <?= form_open("admin/categories/{$c['id']}", ['data-confirm' => 'Hapus kategori?']) ?><input type="hidden" name="_method" value="DELETE"><button class="btn btn-outline-danger" aria-label="Hapus"><i class="bi bi-trash"></i></button><?= form_close() ?>
    </div>
  <?php endforeach ?>
</div>
<?= $this->endSection() ?>
