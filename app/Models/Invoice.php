<?php
declare(strict_types=1);

final class Invoice
{
    public function __construct(private PDO $db)
    {
    }

    /**
     * List invoices with optional status filter and search
     * (matches invoice number or customer name).
     */
    public function all(?string $status = null, ?string $search = null, int $limit = 50): array
    {
        $sql = 'SELECT i.id, i.invoice_no, i.issued_on, i.due_on, i.status, i.total,
                       c.name AS customer_name
                  FROM invoices i
                  JOIN customers c ON c.id = i.customer_id
                 WHERE 1 = 1';
        $params = [];

        if ($status !== null && $status !== '') {
            $sql .= ' AND i.status = :status';
            $params['status'] = $status;
        }
        if ($search !== null && $search !== '') {
            $sql .= ' AND (i.invoice_no LIKE :search OR c.name LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY i.issued_on DESC, i.id DESC LIMIT :limit';

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findWithItems(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT i.*, c.name AS customer_name, c.email AS customer_email
               FROM invoices i
               JOIN customers c ON c.id = i.customer_id
              WHERE i.id = :id'
        );
        $stmt->execute(['id' => $id]);
        $invoice = $stmt->fetch();
        if ($invoice === false) {
            return null;
        }

        $items = $this->db->prepare(
            'SELECT ii.quantity, ii.unit_price, ii.line_total, p.name AS product_name, p.sku
               FROM invoice_items ii
               JOIN products p ON p.id = ii.product_id
              WHERE ii.invoice_id = :id'
        );
        $items->execute(['id' => $id]);
        $invoice['items'] = $items->fetchAll();
        return $invoice;
    }

    /**
     * Create an invoice with line items and deduct stock, atomically.
     *
     * @param array<int, array{product_id:int, quantity:int}> $items
     * @throws RuntimeException when stock is insufficient
     */
    public function createWithItems(int $customerId, array $items, int $dueDays = 14, float $taxRate = 0.0): int
    {
        $products = new Product($this->db);
        $this->db->beginTransaction();
        try {
            $subtotal = 0.0;
            $lines = [];
            foreach ($items as $item) {
                $product = $products->find((int) $item['product_id']);
                if ($product === null) {
                    throw new RuntimeException('Product not found: ' . $item['product_id']);
                }
                $qty = (int) $item['quantity'];
                if ($qty <= 0) {
                    throw new RuntimeException('Quantity must be at least 1 for ' . $product['name']);
                }
                if ((int) $product['stock_qty'] < $qty) {
                    throw new RuntimeException(
                        sprintf('Not enough stock for %s (%d available)', $product['name'], $product['stock_qty'])
                    );
                }
                $lineTotal = $qty * (float) $product['unit_price'];
                $subtotal += $lineTotal;
                $lines[] = [
                    'product_id' => (int) $product['id'],
                    'quantity'   => $qty,
                    'unit_price' => (float) $product['unit_price'],
                    'line_total' => $lineTotal,
                ];
            }

            $tax = round($subtotal * $taxRate, 2);
            $total = $subtotal + $tax;
            $invoiceNo = $this->nextInvoiceNumber();

            $stmt = $this->db->prepare(
                'INSERT INTO invoices (invoice_no, customer_id, issued_on, due_on, status, subtotal, tax, total)
                 VALUES (:invoice_no, :customer_id, CURDATE(), DATE_ADD(CURDATE(), INTERVAL :due_days DAY),
                         :status, :subtotal, :tax, :total)'
            );
            $stmt->execute([
                'invoice_no'  => $invoiceNo,
                'customer_id' => $customerId,
                'due_days'    => $dueDays,
                'status'      => 'pending',
                'subtotal'    => $subtotal,
                'tax'         => $tax,
                'total'       => $total,
            ]);
            $invoiceId = (int) $this->db->lastInsertId();

            $itemStmt = $this->db->prepare(
                'INSERT INTO invoice_items (invoice_id, product_id, quantity, unit_price, line_total)
                 VALUES (:invoice_id, :product_id, :quantity, :unit_price, :line_total)'
            );
            foreach ($lines as $line) {
                $itemStmt->execute(['invoice_id' => $invoiceId] + $line);
                $products->adjustStock($line['product_id'], -$line['quantity'], 'invoice', $invoiceNo);
            }

            $this->db->commit();
            return $invoiceId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function markPaid(int $id): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE invoices SET status = 'paid', paid_at = NOW()
              WHERE id = :id AND status != 'paid'"
        );
        return $stmt->execute(['id' => $id]);
    }

    /** Flip pending invoices past their due date to overdue. Returns rows changed. */
    public function refreshOverdue(): int
    {
        return $this->db->exec(
            "UPDATE invoices SET status = 'overdue'
              WHERE status = 'pending' AND due_on < CURDATE()"
        );
    }

    /** Dashboard KPI figures. */
    public function summary(): array
    {
        $row = $this->db->query(
            "SELECT
                COALESCE(SUM(CASE WHEN status = 'paid'
                                  AND issued_on >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
                                  THEN total END), 0) AS revenue_this_month,
                COALESCE(SUM(CASE WHEN status IN ('pending', 'overdue') THEN total END), 0)
                    AS outstanding,
                SUM(status = 'pending') AS pending_count,
                SUM(issued_on >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)) AS issued_30_days
               FROM invoices"
        )->fetch();

        return [
            'revenue_this_month' => (float) $row['revenue_this_month'],
            'outstanding'        => (float) $row['outstanding'],
            'pending_count'      => (int) $row['pending_count'],
            'issued_30_days'     => (int) $row['issued_30_days'],
        ];
    }

    /** Paid revenue per month for the last N months (chart data). */
    public function monthlySales(int $months = 6): array
    {
        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(issued_on, '%Y-%m') AS ym, SUM(total) AS revenue
               FROM invoices
              WHERE status = 'paid'
                AND issued_on >= DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL :months MONTH)
              GROUP BY ym
              ORDER BY ym ASC"
        );
        $stmt->bindValue(':months', $months - 1, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function nextInvoiceNumber(): string
    {
        $year = date('Y');
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM invoices WHERE invoice_no LIKE :prefix'
        );
        $stmt->execute(['prefix' => "INV-{$year}-%"]);
        $next = (int) $stmt->fetchColumn() + 1;
        return sprintf('INV-%s-%04d', $year, $next);
    }
}
