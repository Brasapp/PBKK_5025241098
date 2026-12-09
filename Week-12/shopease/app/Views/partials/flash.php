<?php if (session('success') || session('error') || session('errors')): ?>
<div class="container mt-3">
    <?php if (session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert"><?= esc(session('success')) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
    <?php endif ?>
    <?php if (session('error')): ?>
        <div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div>
    <?php endif ?>
    <?php if (session('errors')): ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0"><?php foreach ((array) session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul>
        </div>
    <?php endif ?>
</div>
<?php endif ?>
