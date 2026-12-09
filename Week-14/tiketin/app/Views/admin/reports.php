<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-3">Laporan</h1>
<form class="card card-body mb-4 row g-2 flex-row">
  <div class="col-md-4"><label class="form-label small" for="type">Jenis laporan</label>
    <select id="type" name="type" class="form-select"><?php foreach ($types as $k => $l): ?><option value="<?= $k ?>" <?= $type === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></div>
  <div class="col-md-3"><label class="form-label small" for="from">Dari</label><input id="from" type="date" name="from" value="<?= esc($from ?? '') ?>" class="form-control"></div>
  <div class="col-md-3"><label class="form-label small" for="to">Sampai</label><input id="to" type="date" name="to" value="<?= esc($to ?? '') ?>" class="form-control"></div>
  <div class="col-md-2 d-grid align-self-end"><button class="btn btn-primary">Tampilkan</button></div>
</form>
<?php $q = http_build_query(['type' => $type, 'from' => $from, 'to' => $to]); ?>
<div class="card card-body">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h5 fw-semibold mb-0"><?= esc($report['title']) ?></h2>
    <div>
      <a class="btn btn-sm btn-outline-danger" href="<?= site_url('admin/reports/export?format=pdf&' . $q) ?>"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
      <a class="btn btn-sm btn-outline-success" href="<?= site_url('admin/reports/export?format=xlsx&' . $q) ?>"><i class="bi bi-file-earmark-excel"></i> Excel</a>
    </div>
  </div>
  <div class="table-responsive"><table class="table table-sm datatable">
    <thead><tr><?php foreach ($report['headers'] as $h): ?><th><?= esc($h) ?></th><?php endforeach ?></tr></thead>
    <tbody><?php foreach ($report['rows'] as $r): ?><tr><?php foreach ($r as $c): ?><td><?= esc((string) $c) ?></td><?php endforeach ?></tr><?php endforeach ?></tbody>
  </table></div>
</div>
<?= $this->endSection() ?>
