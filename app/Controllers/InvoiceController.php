<?php
declare(strict_types=1);

final class InvoiceController
{
    public function __construct(private PDO $db)
    {
    }

    public function index(): void
    {
        $status = $_GET['status'] ?? null;
        $search = $_GET['search'] ?? null;
        $invoices = (new Invoice($this->db))->all($status, $search);
        require __DIR__ . '/../Views/invoices.php';
    }

    public function create(): void
    {
        $customers = (new Customer($this->db))->all();
        $products  = (new Product($this->db))->all();
        $error     = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        require __DIR__ . '/../Views/invoice-create.php';
    }

    public function store(): void
    {
        $customerId = (int) ($_POST['customer_id'] ?? 0);
        $dueDays    = (int) ($_POST['due_days'] ?? 14);
        $items      = [];
        foreach ((array) ($_POST['product_id'] ?? []) as $i => $productId) {
            $qty = (int) (($_POST['quantity'] ?? [])[$i] ?? 0);
            if ((int) $productId > 0 && $qty > 0) {
                $items[] = ['product_id' => (int) $productId, 'quantity' => $qty];
            }
        }

        try {
            if ($customerId <= 0 || $items === []) {
                throw new RuntimeException('Please choose a customer and at least one product.');
            }
            (new Invoice($this->db))->createWithItems($customerId, $items, $dueDays);
            $_SESSION['success'] = 'Invoice created and stock updated.';
            header('Location: /invoices');
        } catch (RuntimeException $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /invoices/create');
        }
        exit;
    }

    public function markPaid(int $id): void
    {
        (new Invoice($this->db))->markPaid($id);
        $_SESSION['success'] = 'Invoice marked as paid.';
        header('Location: /invoices');
        exit;
    }
}
