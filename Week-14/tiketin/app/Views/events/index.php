<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-3">Jelajahi Acara</h1>
<form class="row g-2 mb-4" role="search">
  <div class="col-md-7"><input name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari nama acara atau lokasi" aria-label="Cari"></div>
  <div class="col-md-3">
    <select name="category" class="form-select" aria-label="Kategori">
      <option value="">Semua kategori</option>
      <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $category == $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option><?php endforeach ?>
    </select>
  </div>
  <div class="col-md-2 d-grid"><button class="btn btn-primary">Filter</button></div>
</form>
<div class="row g-4">
  <?php foreach ($events as $e) echo view('partials/event_card', ['e' => $e]) ?>
  <?php if (! $events): ?><p class="text-muted">Tidak ada acara yang cocok.</p><?php endif ?>
</div>
<div class="mt-4"><?= $pager->links('default', 'default_full') ?></div>
<?= $this->endSection() ?>
