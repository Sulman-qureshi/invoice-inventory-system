<?php
declare(strict_types=1);

final class ProductController
{
    public function __construct(private PDO $db)
    {
    }

    public function index(): void
    {
        $products = (new Product($this->db))->all();
        require __DIR__ . '/../Views/products.php';
    }

    public function store(): void
    {
        (new Product($this->db))->create([
            'name'          => trim((string) ($_POST['name'] ?? '')),
            'sku'           => trim((string) ($_POST['sku'] ?? '')),
            'unit_price'    => (float) ($_POST['unit_price'] ?? 0),
            'stock_qty'     => (int) ($_POST['stock_qty'] ?? 0),
            'capacity'      => (int) ($_POST['capacity'] ?? 0),
            'reorder_level' => (int) ($_POST['reorder_level'] ?? 10),
        ]);
        $_SESSION['success'] = 'Product added.';
        header('Location: /products');
        exit;
    }

    public function restock(int $id): void
    {
        $qty = max(1, (int) ($_POST['quantity'] ?? 0));
        (new Product($this->db))->adjustStock($id, $qty, 'restock');
        $_SESSION['success'] = 'Stock updated.';
        header('Location: /products');
        exit;
    }

    public function destroy(int $id): void
    {
        (new Product($this->db))->delete($id);
        $_SESSION['success'] = 'Product deleted.';
        header('Location: /products');
        exit;
    }
}
