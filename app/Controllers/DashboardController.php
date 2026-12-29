<?php
declare(strict_types=1);

final class DashboardController
{
    public function __construct(private PDO $db)
    {
    }

    public function index(): void
    {
        $invoices = new Invoice($this->db);
        $products = new Product($this->db);

        $invoices->refreshOverdue();

        $summary       = $invoices->summary();
        $recentInvoices = $invoices->all(null, null, 7);
        $allProducts   = $products->all();
        $lowStock      = $products->lowStock();
        $monthlySales  = $invoices->monthlySales(6);

        require __DIR__ . '/../Views/dashboard.php';
    }
}
