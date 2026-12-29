<?php
declare(strict_types=1);

/** Shared layout helpers for server-rendered pages. */

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function pkr(float $amount): string
{
    return 'PKR ' . number_format($amount);
}

function statusBadge(string $status): string
{
    $class = ['paid' => 'badge-green', 'pending' => 'badge-amber', 'overdue' => 'badge-red'][$status]
        ?? 'badge-slate';
    return '<span class="badge ' . $class . '">' . e(ucfirst($status)) . '</span>';
}

function layoutHeader(string $title, string $active): void
{
    $links = [
        '/'         => ['▦', 'Dashboard'],
        '/invoices' => ['▤', 'Invoices'],
        '/products' => ['⬢', 'Products'],
    ];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title) ?> — StockLedger</title>
<link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
<div class="app">
  <aside class="sidebar">
    <div class="brand">
      <div class="brand-mark">SL</div>
      <div>
        <div class="brand-name">StockLedger</div>
        <div class="brand-sub">Invoice &amp; Inventory</div>
      </div>
    </div>
    <nav class="nav">
      <?php foreach ($links as $href => [$icon, $label]): ?>
        <a class="nav-item<?= $active === $href ? ' active' : '' ?>" href="<?= e($href) ?>">
          <span class="nav-ico"><?= e($icon) ?></span> <?= e($label) ?>
        </a>
      <?php endforeach; ?>
    </nav>
  </aside>
  <main class="main">
    <?php if (!empty($_SESSION['success'])): ?>
      <div class="card" style="margin-bottom:16px;border-color:#c9d2b8;background:#f2f0e2">
        <?= e($_SESSION['success']) ?>
      </div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php
}

function layoutFooter(): void
{
    ?>
    <footer class="footer">StockLedger — portfolio demo project built with PHP &amp; MySQL.</footer>
  </main>
</div>
</body>
</html>
    <?php
}
