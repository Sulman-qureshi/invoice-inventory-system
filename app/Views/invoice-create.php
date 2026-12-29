<?php
declare(strict_types=1);
/** @var array $customers @var array $products @var ?string $error */
require __DIR__ . '/layout.php';
layoutHeader('Create Invoice', '/invoices');
?>
<header class="topbar">
  <div>
    <h1>Create Invoice</h1>
    <p class="subtitle">Stock is deducted automatically when the invoice is created.</p>
  </div>
</header>

<section class="card" style="max-width:640px">
  <?php if ($error): ?>
    <div class="card" style="margin-bottom:16px;border-color:#fecaca;background:#f6e3dd"><?= e($error) ?></div>
  <?php endif; ?>
  <form method="post" action="/invoices" class="modal" style="box-shadow:none;padding:0;width:auto">
    <label>Customer
      <select name="customer_id" required>
        <option value="">Select customer…</option>
        <?php foreach ($customers as $customer): ?>
          <option value="<?= (int) $customer['id'] ?>"><?= e($customer['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <div class="form-row">
      <label>Product
        <select name="product_id[]" required>
          <option value="">Select product…</option>
          <?php foreach ($products as $product): ?>
            <option value="<?= (int) $product['id'] ?>">
              <?= e($product['name']) ?> — <?= e(pkr((float) $product['unit_price'])) ?>
              (<?= (int) $product['stock_qty'] ?> in stock)
            </option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Quantity
        <input type="number" name="quantity[]" min="1" value="10" required>
      </label>
    </div>
    <label>Due in
      <select name="due_days">
        <option value="7">7 days</option>
        <option value="14" selected>14 days</option>
        <option value="30">30 days</option>
      </select>
    </label>
    <div class="modal-actions">
      <a class="btn btn-ghost" href="/invoices" style="display:inline-flex;align-items:center;text-decoration:none">Cancel</a>
      <button class="btn btn-primary" type="submit">Create Invoice</button>
    </div>
  </form>
</section>
<?php layoutFooter(); ?>
