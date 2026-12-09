<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $a = $account; ?>
<h1 class="h3 fw-bold mb-3"><?= $a ? 'Edit' : 'Tambah' ?> Pengguna</h1>
<div class="card card-body" style="max-width:640px">
  <?= form_open($a ? "admin/users/{$a['id']}" : 'admin/users') ?>
    <?php if ($a): ?><input type="hidden" name="_method" value="PUT"><?php endif ?>
    <div class="mb-2"><label class="form-label" for="name">Nama</label><input id="name" name="name" class="form-control" value="<?= esc(old('name', $a['name'] ?? '')) ?>" required></div>
    <div class="mb-2"><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" class="form-control" value="<?= esc(old('email', $a['email'] ?? '')) ?>" required></div>
    <div class="mb-2"><label class="form-label" for="phone">No. HP</label><input id="phone" name="phone" class="form-control" value="<?= esc(old('phone', $a['phone'] ?? '')) ?>"></div>
    <div class="row">
      <div class="col-md-6 mb-2"><label class="form-label" for="role">Role</label>
        <select id="role" name="role_id" class="form-select"><?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>" <?= old('role_id', $a['role_id'] ?? '') == $r['id'] ? 'selected' : '' ?> class="text-capitalize"><?= esc($r['role_name']) ?></option><?php endforeach ?></select></div>
      <div class="col-md-6 mb-2"><label class="form-label" for="status">Status</label>
        <select id="status" name="status" class="form-select"><?php foreach (['active', 'inactive'] as $s): ?><option <?= old('status', $a['status'] ?? 'active') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select></div>
    </div>
    <div class="mb-3"><label class="form-label" for="pw">Password <?= $a ? '(kosongkan jika tidak diubah)' : '' ?></label><input id="pw" type="password" name="password" class="form-control" <?= $a ? '' : 'required' ?> minlength="8"></div>
    <button class="btn btn-primary">Simpan</button> <a href="<?= site_url('admin/users') ?>" class="btn btn-link">Batal</a>
  <?= form_close() ?>
</div>
<?= $this->endSection() ?>
