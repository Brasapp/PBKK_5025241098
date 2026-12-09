<!doctype html>
<html><head><meta charset="utf-8"><style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #0f172a; }
  h1 { color: #123B72; font-size: 16px; margin: 0 0 4px; }
  table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  th { background: #123B72; color: #fff; text-align: left; padding: 5px; }
  td { border-bottom: 1px solid #e2e8f0; padding: 4px 5px; }
</style></head>
<body>
  <h1>TIKETIN — <?= esc($title) ?></h1>
  <div>Periode: <?= esc($from ?? 'awal') ?> s/d <?= esc($to ?? 'sekarang') ?> · Dicetak <?= date('d M Y H:i') ?></div>
  <table>
    <thead><tr><?php foreach ($headers as $h): ?><th><?= esc($h) ?></th><?php endforeach ?></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?><tr><?php foreach ($r as $c): ?><td><?= esc((string) $c) ?></td><?php endforeach ?></tr><?php endforeach ?>
      <?php if (! $rows): ?><tr><td colspan="<?= count($headers) ?>">Tidak ada data.</td></tr><?php endif ?>
    </tbody>
  </table>
</body></html>
