<?php
declare(strict_types=1);
/** @var array $summary @var array $recentInvoices @var array $allProducts @var array $lowStock @var array $monthlySales */
require __DIR__ . '/layout.php';
layoutHeader('Dashboard', '/');
?>
<header class="topbar">
  <div>
    <h1>Invoice &amp; Inventory Dashboard</h1>
    <p class="subtitle">Track sales, payments, and stock levels in one place.</p>
  </div>
  <div class="topbar-actions">
    <a class="btn btn-primary" href="/invoices/create" style="display:inline-flex;align-items:center;text-decoration:none">+ New Invoice</a>
  </div>
</header>

<section class="kpi-grid">
  <article class="card kpi">
    <div class="kpi-top"><span class="kpi-ico ico-teal">₨</span></div>
    <div class="kpi-value"><?= e(pkr($summary['revenue_this_month'])) ?></div>
    <div class="kpi-label">Revenue this month</div>
  </article>
  <article class="card kpi">
    <div class="kpi-top"><span class="kpi-ico ico-amber">◷</span>
      <span class="badge badge-amber"><?= (int) $summary['pending_count'] ?> pending</span></div>
    <div class="kpi-value"><?= e(pkr($summary['outstanding'])) ?></div>
    <div class="kpi-label">Outstanding payments</div>
  </article>
  <article class="card kpi">
    <div class="kpi-top"><span class="kpi-ico ico-sky">▤</span></div>
    <div class="kpi-value"><?= (int) $summary['issued_30_days'] ?></div>
    <div class="kpi-label">Invoices issued (30 days)</div>
  </article>
  <article class="card kpi">
    <div class="kpi-top"><span class="kpi-ico ico-red">⚠</span>
      <?php if ($lowStock): ?><span class="badge badge-red">Action needed</span><?php endif; ?></div>
    <div class="kpi-value"><?= count($lowStock) ?> items</div>
    <div class="kpi-label">Below reorder level</div>
  </article>
</section>

<div class="content-grid">
  <div class="col-main">
    <section class="card">
      <div class="card-head">
        <div><h2>Recent Invoices</h2><p class="card-sub">Latest activity</p></div>
        <a class="btn btn-ghost btn-sm" href="/invoices" style="display:inline-flex;align-items:center;text-decoration:none">View all</a>
      </div>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Invoice</th><th>Customer</th><th>Issued</th><th>Due</th><th>Amount</th><th>Status</th></tr></thead>
          <tbody>
          <?php foreach ($recentInvoices as $inv): ?>
            <tr>
              <td class="inv-no"><?= e($inv['invoice_no']) ?></td>
              <td class="customer"><?= e($inv['customer_name']) ?></td>
              <td class="muted"><?= e(date('d M Y', strtotime($inv['issued_on']))) ?></td>
              <td class="muted"><?= e(date('d M Y', strtotime($inv['due_on']))) ?></td>
              <td class="money"><?= e(pkr((float) $inv['total'])) ?></td>
              <td><?= statusBadge($inv['status']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="card">
      <div class="card-head">
        <div><h2>Product Stock Levels</h2><p class="card-sub">Warehouse A</p></div>
        <span class="badge badge-red"><?= count($lowStock) ?> low stock</span>
      </div>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Product</th><th>SKU</th><th>Unit Price</th><th>Stock</th><th>Level</th></tr></thead>
          <tbody>
          <?php foreach ($allProducts as $p):
              $stock = (int) $p['stock_qty'];
              $reorder = (int) $p['reorder_level'];
              $capacity = max(1, (int) $p['capacity']);
              $pct = min(100, (int) round($stock / $capacity * 100));
              if ($stock <= $reorder * 0.5) { [$label, $badge, $color] = ['Critical', 'badge-red', '#b44a3c']; }
              elseif ($stock <= $reorder)   { [$label, $badge, $color] = ['Low', 'badge-amber', '#c47b2a']; }
              else                          { [$label, $badge, $color] = ['In Stock', 'badge-green', '#315c46']; }
          ?>
            <tr>
              <td class="customer"><?= e($p['name']) ?></td>
              <td class="sku"><?= e($p['sku']) ?></td>
              <td class="money"><?= e(pkr((float) $p['unit_price'])) ?></td>
              <td><div class="stock-cell">
                <div class="stock-track"><div class="stock-fill" style="width:<?= $pct ?>%;background:<?= $color ?>"></div></div>
                <span class="stock-num"><?= $stock ?> <small>/ <?= (int) $p['capacity'] ?></small></span>
              </div></td>
              <td><span class="badge <?= $badge ?>"><?= $label ?></span></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <div class="col-side">
    <section class="card">
      <div class="card-head"><div><h2>Stock Alerts</h2><p class="card-sub">Products needing restock</p></div></div>
      <?php if (!$lowStock): ?>
        <p class="muted">All products are above their reorder level.</p>
      <?php else: ?>
      <ul class="alert-list">
        <?php foreach ($lowStock as $p): ?>
          <li class="alert-item">
            <span class="alert-dot <?= (int) $p['stock_qty'] <= (int) $p['reorder_level'] * 0.5 ? 'red' : 'amber' ?>"></span>
            <div>
              <div class="alert-name"><?= e($p['name']) ?></div>
              <div class="alert-meta">Only <?= (int) $p['stock_qty'] ?> left · reorder level <?= (int) $p['reorder_level'] ?> · <?= e($p['sku']) ?></div>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </section>
  </div>
</div>
<?php layoutFooter(); ?>
