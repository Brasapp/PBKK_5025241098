<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 fw-bold mb-0">Acara</h1>
  <a class="btn btn-primary" href="<?= site_url('admin/events/new') ?>"><i class="bi bi-plus"></i> Tambah Acara</a>
</div>
<div class="mb-3">
  <?php foreach (['' => 'Semua', 'draft' => 'Draft', 'published' => 'Published', 'archived' => 'Arsip'] as $k => $l): ?>
    <a class="btn btn-sm <?= $status == $k ? 'btn-primary' : 'btn-outline-primary' ?>" href="?status=<?= $k ?>"><?= $l ?></a>
  <?php endforeach ?>
</div>
<div class="card card-body"><div class="table-responsive">
<table class="table align-middle datatable">
  <thead><tr><th>Acara</th><th>Kategori</th><th>Tanggal</th><th>Lokasi</th><th>Organizer</th><th>Status</th><th></th></tr></thead>
  <tbody><?php foreach ($events as $e): ?>
    <tr>
      <td><?= esc($e['event_name']) ?></td><td><?= esc($e['category_name']) ?></td><td data-order="<?= $e['event_date'] ?>"><?= tgl($e['event_date']) ?></td>
      <td><?= esc($e['venue']) ?></td><td><?= esc($e['organizer_name']) ?></td><td><?= status_badge($e['status']) ?></td>
      <td class="text-nowrap">
        <a class="btn btn-sm btn-outline-primary" href="<?= site_url("admin/events/{$e['id']}/tickets") ?>">Tiket</a>
        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url("admin/events/{$e['id']}/edit") ?>">Edit</a>
        <?= form_open("admin/events/{$e['id']}", ['class' => 'd-inline', 'data-confirm' => 'Hapus/arsipkan acara ini?']) ?><input type="hidden" name="_method" value="DELETE"><button class="btn btn-sm btn-outline-danger">Hapus</button><?= form_close() ?>
      </td>
    </tr>
  <?php endforeach ?></tbody>
</table>
</div></div>
<?= $this->endSection() ?>
