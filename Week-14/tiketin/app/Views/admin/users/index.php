<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 fw-bold mb-0">Pengguna</h1>
  <a class="btn btn-primary" href="<?= site_url('admin/users/new') ?>"><i class="bi bi-plus"></i> Tambah</a>
</div>
<div class="card card-body"><div class="table-responsive">
<table class="table align-middle datatable">
  <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Dibuat</th><th></th></tr></thead>
  <tbody><?php foreach ($users as $x): ?>
    <tr>
      <td><?= esc($x['name']) ?></td><td><?= esc($x['email']) ?></td><td class="text-capitalize"><?= esc($x['role_name']) ?></td>
      <td><?= status_badge($x['status']) ?></td><td><?= tgl($x['created_at']) ?></td>
      <td class="text-nowrap">
        <a class="btn btn-sm btn-outline-primary" href="<?= site_url("admin/users/{$x['id']}/edit") ?>">Edit</a>
        <?= form_open("admin/users/{$x['id']}/toggle", ['class' => 'd-inline']) ?><button class="btn btn-sm btn-outline-secondary"><?= $x['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></button><?= form_close() ?>
        <?= form_open("admin/users/{$x['id']}", ['class' => 'd-inline', 'data-confirm' => 'Hapus pengguna ini?']) ?><input type="hidden" name="_method" value="DELETE"><button class="btn btn-sm btn-outline-danger">Hapus</button><?= form_close() ?>
      </td>
    </tr>
  <?php endforeach ?></tbody>
</table>
</div></div>
<?= $this->endSection() ?>
