<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="ShopEase — toko online untuk belanja mudah dengan harga ramah.">
    <title><?= esc($title ?? 'ShopEase') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('css/shopease.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<?= $this->include('partials/navbar') ?>
<main class="flex-grow-1">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
</main>
<?= $this->include('partials/footer') ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
