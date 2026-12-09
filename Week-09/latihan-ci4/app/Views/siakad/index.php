<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Data Mahasiswa</h2>
    <a href="<?= site_url('siakad/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
</div>
<form class="mb-3" method="get" action="<?= site_url('siakad') ?>">
    <div class="input-group">
        <input type="search" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari NIM atau nama..." aria-label="Cari">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>NIM</th><th>Nama</th><th>Email</th><th>Prodi</th><th>Angkatan</th><th>IPK</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php if ($mahasiswa === []): ?>
                <tr><td colspan="7" class="text-center text-muted py-4"><?= $q !== '' ? 'Tidak ada mahasiswa yang cocok.' : 'Belum ada data mahasiswa.' ?></td></tr>
            <?php endif ?>
            <?php foreach ($mahasiswa as $m): ?>
                <tr>
                    <td><?= esc($m['nim']) ?></td>
                    <td><?= esc($m['nama']) ?></td>
                    <td><?= esc($m['email']) ?></td>
                    <td><?= esc($m['prodi']) ?></td>
                    <td><?= esc($m['angkatan']) ?></td>
                    <td><?= number_format((float) $m['ipk'], 2) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= site_url("siakad/{$m['id']}/edit") ?>" class="btn btn-sm btn-outline-primary">Ubah</a>
                        <form action="<?= site_url("siakad/{$m['id']}/delete") ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus data mahasiswa ini?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
