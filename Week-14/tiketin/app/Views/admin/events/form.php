<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $e = $event; $v = static fn ($k, $d = '') => esc(old($k, $e[$k] ?? $d)); ?>
<h1 class="h3 fw-bold mb-3"><?= $e ? 'Edit' : 'Tambah' ?> Acara</h1>
<div class="row g-4">
<div class="col-xl-8"><div class="card card-body">
  <?= form_open_multipart($e ? "admin/events/{$e['id']}" : 'admin/events') ?>
    <?php if ($e): ?><input type="hidden" name="_method" value="PUT"><?php endif ?>
    <div class="mb-2"><label class="form-label" for="n">Nama acara</label><input id="n" name="event_name" class="form-control" value="<?= $v('event_name') ?>" required></div>
    <div class="row">
      <div class="col-md-6 mb-2"><label class="form-label" for="c">Kategori</label>
        <select id="c" name="category_id" class="form-select" required><?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $v('category_id') == $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-6 mb-2"><label class="form-label" for="s">Status publikasi</label>
        <select id="s" name="status" class="form-select"><?php foreach (['draft', 'published', 'archived'] as $s): ?><option <?= $v('status', 'draft') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select></div>
    </div>
    <?php if ($organizers): ?>
      <div class="mb-2"><label class="form-label" for="o">Organizer</label>
        <select id="o" name="organizer_id" class="form-select"><?php foreach ($organizers as $o): ?><option value="<?= $o['id'] ?>" <?= $v('organizer_id', session('user')['id']) == $o['id'] ? 'selected' : '' ?>><?= esc($o['name']) ?></option><?php endforeach ?></select></div>
    <?php endif ?>
    <div class="mb-2"><label class="form-label" for="d">Deskripsi</label><textarea id="d" name="description" rows="5" class="form-control"><?= $v('description') ?></textarea></div>
    <div class="row">
      <div class="col-md-4 mb-2"><label class="form-label" for="dt">Tanggal</label><input id="dt" type="date" name="event_date" class="form-control" value="<?= $v('event_date') ?>" required></div>
      <div class="col-md-4 mb-2"><label class="form-label" for="st">Mulai</label><input id="st" type="time" name="start_time" class="form-control" value="<?= substr($v('start_time'), 0, 5) ?>" required></div>
      <div class="col-md-4 mb-2"><label class="form-label" for="et">Selesai</label><input id="et" type="time" name="end_time" class="form-control" value="<?= substr($v('end_time'), 0, 5) ?>"></div>
    </div>
    <div class="mb-2"><label class="form-label" for="ve">Venue</label><input id="ve" name="venue" class="form-control" value="<?= $v('venue') ?>" required></div>
    <div class="mb-2"><label class="form-label" for="ad">Alamat</label><input id="ad" name="address" class="form-control" value="<?= $v('address') ?>"></div>
    <div class="mb-3"><label class="form-label" for="p">Poster (JPG/PNG/WebP, maks 2MB)</label><input id="p" type="file" name="poster" class="form-control" accept="image/jpeg,image/png,image/webp">
      <?php if (! empty($e['poster'])): ?><img src="<?= poster_url($e['poster']) ?>" class="img-thumbnail mt-2" style="max-width:240px" alt="Poster saat ini"><?php endif ?></div>
    <button class="btn btn-primary">Simpan</button> <a href="<?= site_url('admin/events') ?>" class="btn btn-link">Batal</a>
  <?= form_close() ?>
</div></div>

<?php if ($e): ?>
<div class="col-xl-4"><div class="card card-body">
  <h2 class="h6 fw-semibold">Petugas Check-in</h2>
  <?php foreach ($assigned as $a): ?>
    <div class="d-flex justify-content-between align-items-center border-bottom py-1 small">
      <span><?= esc($a['name']) ?><br><span class="text-muted"><?= esc($a['email']) ?></span></span>
      <?= form_open("admin/events/{$e['id']}/officers/{$a['officer_id']}") ?><input type="hidden" name="_method" value="DELETE"><button class="btn btn-sm btn-link text-danger">Lepas</button><?= form_close() ?>
    </div>
  <?php endforeach ?>
  <?= form_open("admin/events/{$e['id']}/officers", ['class' => 'd-flex gap-2 mt-2']) ?>
    <select name="officer_id" class="form-select form-select-sm" aria-label="Petugas"><?php foreach ($officers as $o): ?><option value="<?= $o['id'] ?>"><?= esc($o['name']) ?></option><?php endforeach ?></select>
    <button class="btn btn-sm btn-primary">Tugaskan</button>
  <?= form_close() ?>
</div></div>
<?php endif ?>
</div>
<?= $this->endSection() ?>
