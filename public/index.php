<?php
declare(strict_types=1);

/**
 * StockLedger front controller.
 * Run locally with:  php -S localhost:8000 -t public
 */

session_start();

require __DIR__ . '/../config/database.php';
require __DIR__ . '/../app/Models/Product.php';
require __DIR__ . '/../app/Models/Customer.php';
require __DIR__ . '/../app/Models/Invoice.php';
require __DIR__ . '/../app/Controllers/DashboardController.php';
require __DIR__ . '/../app/Controllers/InvoiceController.php';
require __DIR__ . '/../app/Controllers/ProductController.php';

$db     = Database::connection();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path   = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path   = rtrim($path, '/') ?: '/';

$dashboard = new DashboardController($db);
$invoices  = new InvoiceController($db);
$products  = new ProductController($db);

if ($method === 'GET' && $path === '/') {
    $dashboard->index();
} elseif ($method === 'GET' && $path === '/invoices') {
    $invoices->index();
} elseif ($method === 'GET' && $path === '/invoices/create') {
    $invoices->create();
} elseif ($method === 'POST' && $path === '/invoices') {
    $invoices->store();
} elseif ($method === 'POST' && preg_match('#^/invoices/(\d+)/pay$#', $path, $m)) {
    $invoices->markPaid((int) $m[1]);
} elseif ($method === 'GET' && $path === '/products') {
    $products->index();
} elseif ($method === 'POST' && $path === '/products') {
    $products->store();
} elseif ($method === 'POST' && preg_match('#^/products/(\d+)/restock$#', $path, $m)) {
    $products->restock((int) $m[1]);
} elseif ($method === 'POST' && preg_match('#^/products/(\d+)/delete$#', $path, $m)) {
    $products->destroy((int) $m[1]);
} else {
    http_response_code(404);
    echo '404 — Page not found';
}
