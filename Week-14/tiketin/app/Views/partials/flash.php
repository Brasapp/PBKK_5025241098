<?php if ($m = session()->getFlashdata('success')): ?>
  <div class="alert alert-success alert-dismissible fade show"><?= esc($m) ?><button class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
<?php endif ?>
<?php if ($m = session()->getFlashdata('error')): ?>
  <div class="alert alert-danger alert-dismissible fade show"><?= esc($m) ?><button class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
<?php endif ?>
<?php if ($errs = session()->getFlashdata('errors')): ?>
  <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errs as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul></div>
<?php endif ?>
