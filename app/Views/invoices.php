<?php
declare(strict_types=1);
/** @var array $invoices */
require __DIR__ . '/layout.php';
layoutHeader('Invoices', '/invoices');
$current = $_GET['status'] ?? 'all';
?>
<header class="topbar">
  <div>
    <h1>Invoices</h1>
    <p class="subtitle"><?= count($invoices) ?> invoice(s) found.</p>
  </div>
  <div class="topbar-actions">
    <form method="get" action="/invoices" class="search-box">
      <span class="search-ico">⌕</span>
      <input type="text" name="search" placeholder="Search invoice no. or customer…"
             value="<?= e($_GET['search'] ?? '') ?>">
    </form>
    <a class="btn btn-primary" href="/invoices/create" style="display:inline-flex;align-items:center;text-decoration:none">+ New Invoice</a>
  </div>
</header>

<section class="card">
  <div class="card-head">
    <div><h2>All Invoices</h2></div>
    <div class="filter-chips">
      <?php foreach (['all' => 'All', 'paid' => 'Paid', 'pending' => 'Pending', 'overdue' => 'Overdue'] as $value => $label): ?>
        <a class="chip<?= $current === $value ? ' active' : '' ?>" style="text-decoration:none"
           href="/invoices<?= $value === 'all' ? '' : '?status=' . $value ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Invoice</th><th>Customer</th><th>Issued</th><th>Due</th><th>Amount</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($invoices as $inv): ?>
        <tr>
          <td class="inv-no"><?= e($inv['invoice_no']) ?></td>
          <td class="customer"><?= e($inv['customer_name']) ?></td>
          <td class="muted"><?= e(date('d M Y', strtotime($inv['issued_on']))) ?></td>
          <td class="muted"><?= e(date('d M Y', strtotime($inv['due_on']))) ?></td>
          <td class="money"><?= e(pkr((float) $inv['total'])) ?></td>
          <td><?= statusBadge($inv['status']) ?></td>
          <td>
            <?php if ($inv['status'] !== 'paid'): ?>
              <form method="post" action="/invoices/<?= (int) $inv['id'] ?>/pay">
                <button type="submit" class="btn btn-outline-teal">Mark Paid</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php if (!$invoices): ?>
      <div class="empty-state">No invoices match your search or filter.</div>
    <?php endif; ?>
  </div>
</section>
<?php layoutFooter(); ?>
