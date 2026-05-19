<?php

declare(strict_types=1);

$checks = [
    'PHP version' => PHP_VERSION,
    'OPcache' => extension_loaded('opcache') ? 'enabled' : 'disabled',
    'PDO MySQL' => extension_loaded('pdo_mysql') ? 'enabled' : 'disabled',
    'Redis' => extension_loaded('redis') ? 'enabled' : 'disabled',
    'Intl' => extension_loaded('intl') ? 'enabled' : 'disabled',
];

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>B2B Suite – Plugin Status</title>
<style>
  body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #0f172a; color: #e2e8f0; margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
  .card { background: #1e293b; border: 1px solid #334155; border-radius: 12px; padding: 2.5rem 3rem; max-width: 520px; width: 100%; box-shadow: 0 25px 50px rgba(0,0,0,.5); }
  h1 { margin: 0 0 .25rem; font-size: 1.6rem; color: #f8fafc; }
  p.sub { color: #94a3b8; margin: 0 0 2rem; font-size: .95rem; }
  table { width: 100%; border-collapse: collapse; }
  td { padding: .45rem 0; border-bottom: 1px solid #334155; font-size: .9rem; }
  td:last-child { text-align: right; }
  .ok { color: #4ade80; font-weight: 600; }
  .warn { color: #facc15; font-weight: 600; }
  .footer { margin-top: 2rem; font-size: .8rem; color: #475569; text-align: center; }
</style>
</head>
<body>
<div class="card">
  <h1>Shopware B2B Suite</h1>
  <p class="sub">Plugin environment status</p>
  <table>
<?php foreach ($checks as $label => $value): ?>
    <tr>
      <td><?= htmlspecialchars($label) ?></td>
      <td class="<?= str_contains((string) $value, 'disabled') ? 'warn' : 'ok' ?>">
        <?= htmlspecialchars((string) $value) ?>
      </td>
    </tr>
<?php endforeach; ?>
  </table>
  <div class="footer">
    This plugin requires installation into a Shopware 6 project.<br>
    For quality checks: <code>make test</code>
  </div>
</div>
</body>
</html>
