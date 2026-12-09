<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $dt = static fn ($d) => $d ? date('Y-m-d\TH:i', strtotime($d)) : ''; ?>
<a href="<?= site_url('admin/events') ?>">&larr; Acara</a>
<h1 class="h3 fw-bold mb-3">Kategori Tiket · <?= esc($event['event_name']) ?></h1>
<div class="card card-body mb-4">
  <h2 class="h6 fw-semibold">Tambah kategori tiket</h2>
  <?= form_open("admin/events/{$event['id']}/tickets", ['class' => 'row g-2']) ?>
    <div class="col-md-3"><input name="ticket_name" class="form-control" placeholder="Early Bird / Regular / VIP" required aria-label="Nama tiket"></div>
    <div class="col-md-2"><input name="price" type="number" min="0" step="1000" class="form-control" placeholder="Harga" required aria-label="Harga"></div>
    <div class="col-md-1"><input name="quota" type="number" min="0" class="form-control" placeholder="Kuota" required aria-label="Kuota"></div>
    <div class="col-md-1"><input name="max_per_order" type="number" min="1" value="5" class="form-control" required aria-label="Maks per pesanan" title="Maks per pesanan"></div>
    <div class="col-md-2"><input name="sale_start" type="datetime-local" class="form-control" aria-label="Mulai jual" title="Mulai jual"></div>
    <div class="col-md-2"><input name="sale_end" type="datetime-local" class="form-control" aria-label="Akhir jual" title="Akhir jual"></div>
    <input type="hidden" name="status" value="active">
    <div class="col-md-1 d-grid"><button class="btn btn-primary">Tambah</button></div>
  <?= form_close() ?>
</div>
<div class="card card-body"><div class="table-responsive">
<table class="table align-middle small">
  <thead><tr><th>Nama</th><th>Harga</th><th>Kuota</th><th>Maks</th><th>Mulai jual</th><th>Akhir jual</th><th>Status</th><th>Terjual / Reservasi / Sisa</th><th></th></tr></thead>
  <tbody><?php foreach ($tickets as $t): $f = "t{$t['id']}"; ?>
    <tr>
      <td><input form="<?= $f ?>" name="ticket_name" class="form-control form-control-sm" value="<?= esc($t['ticket_name']) ?>" aria-label="Nama"></td>
      <td><input form="<?= $f ?>" name="price" type="number" min="0" class="form-control form-control-sm" value="<?= (float) $t['price'] ?>" aria-label="Harga"></td>
      <td><input form="<?= $f ?>" name="quota" type="number" min="0" class="form-control form-control-sm" style="width:80px" value="<?= $t['quota'] ?>" aria-label="Kuota"></td>
      <td><input form="<?= $f ?>" name="max_per_order" type="number" min="1" class="form-control form-control-sm" style="width:64px" value="<?= $t['max_per_order'] ?>" aria-label="Maks"></td>
      <td><input form="<?= $f ?>" name="sale_start" type="datetime-local" class="form-control form-control-sm" value="<?= $dt($t['sale_start']) ?>" aria-label="Mulai jual"></td>
      <td><input form="<?= $f ?>" name="sale_end" type="datetime-local" class="form-control form-control-sm" value="<?= $dt($t['sale_end']) ?>" aria-label="Akhir jual"></td>
      <td><select form="<?= $f ?>" name="status" class="form-select form-select-sm" aria-label="Status"><?php foreach (['active', 'inactive'] as $s): ?><option <?= $t['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select></td>
      <td><?= $t['sold_qty'] ?> / <?= $t['reserved_qty'] ?> / <strong><?= available($t) ?></strong></td>
      <td class="text-nowrap">
        <?= form_open("admin/tickets/{$t['id']}", ['id' => $f, 'class' => 'd-inline']) ?><input type="hidden" name="_method" value="PUT"><button class="btn btn-sm btn-outline-primary">Simpan</button><?= form_close() ?>
        <?= form_open("admin/tickets/{$t['id']}", ['class' => 'd-inline', 'data-confirm' => 'Hapus kategori tiket?']) ?><input type="hidden" name="_method" value="DELETE"><button class="btn btn-sm btn-outline-danger" aria-label="Hapus"><i class="bi bi-trash"></i></button><?= form_close() ?>
      </td>
    </tr>
  <?php endforeach ?></tbody>
</table>
</div></div>
<?= $this->endSection() ?>
