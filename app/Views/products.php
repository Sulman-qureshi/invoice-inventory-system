<?php
declare(strict_types=1);
/** @var array $products */
require __DIR__ . '/layout.php';
layoutHeader('Products', '/products');
?>
<header class="topbar">
  <div>
    <h1>Products</h1>
    <p class="subtitle">Manage catalogue items and stock levels.</p>
  </div>
</header>

<section class="card" style="margin-bottom:16px">
  <div class="card-head"><div><h2>Add Product</h2></div></div>
  <form method="post" action="/products" class="modal" style="box-shadow:none;padding:0;width:auto">
    <div class="form-row">
      <label>Product name<input type="text" name="name" required placeholder="e.g. Basmati Rice 25kg"></label>
      <label>SKU<input type="text" name="sku" required placeholder="e.g. GRC-RICE-25"></label>
    </div>
    <div class="form-row">
      <label>Unit price (PKR)<input type="number" name="unit_price" min="0" step="0.01" required></label>
      <label>Opening stock<input type="number" name="stock_qty" min="0" value="0"></label>
    </div>
    <div class="form-row">
      <label>Warehouse capacity<input type="number" name="capacity" min="0" value="100"></label>
      <label>Reorder level<input type="number" name="reorder_level" min="0" value="10"></label>
    </div>
    <div class="modal-actions">
      <button class="btn btn-primary" type="submit">Add Product</button>
    </div>
  </form>
</section>

<section class="card">
  <div class="card-head"><div><h2>Catalogue</h2><p class="card-sub"><?= count($products) ?> products</p></div></div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Product</th><th>SKU</th><th>Unit Price</th><th>Stock</th><th>Restock</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td class="customer"><?= e($p['name']) ?></td>
          <td class="sku"><?= e($p['sku']) ?></td>
          <td class="money"><?= e(pkr((float) $p['unit_price'])) ?></td>
          <td><b><?= (int) $p['stock_qty'] ?></b> <span class="muted">/ <?= (int) $p['capacity'] ?></span>
            <?php if ((int) $p['stock_qty'] <= (int) $p['reorder_level']): ?>
              <span class="badge badge-amber">Low</span>
            <?php endif; ?>
          </td>
          <td>
            <form method="post" action="/products/<?= (int) $p['id'] ?>/restock" style="display:flex;gap:6px">
              <input type="number" name="quantity" min="1" value="50"
                     style="width:72px;height:30px;border:1px solid var(--line);border-radius:8px;padding:0 8px;font:inherit">
              <button type="submit" class="btn btn-outline-teal">Add</button>
            </form>
          </td>
          <td>
            <form method="post" action="/products/<?= (int) $p['id'] ?>/delete"
                  onsubmit="return confirm('Delete this product?')">
              <button type="submit" class="btn btn-ghost btn-sm">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php layoutFooter(); ?>
