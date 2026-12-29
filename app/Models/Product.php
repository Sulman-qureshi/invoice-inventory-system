<?php
declare(strict_types=1);

final class Product
{
    public function __construct(private PDO $db)
    {
    }

    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT id, name, sku, unit_price, stock_qty, capacity, reorder_level
               FROM products
              ORDER BY name ASC'
        );
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, sku, unit_price, stock_qty, capacity, reorder_level
               FROM products WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();
        return $product === false ? null : $product;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (name, sku, unit_price, stock_qty, capacity, reorder_level)
             VALUES (:name, :sku, :unit_price, :stock_qty, :capacity, :reorder_level)'
        );
        $stmt->execute([
            'name'          => $data['name'],
            'sku'           => $data['sku'],
            'unit_price'    => $data['unit_price'],
            'stock_qty'     => $data['stock_qty'] ?? 0,
            'capacity'      => $data['capacity'] ?? 0,
            'reorder_level' => $data['reorder_level'] ?? 10,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE products
                SET name = :name, sku = :sku, unit_price = :unit_price,
                    capacity = :capacity, reorder_level = :reorder_level
              WHERE id = :id'
        );
        return $stmt->execute([
            'id'            => $id,
            'name'          => $data['name'],
            'sku'           => $data['sku'],
            'unit_price'    => $data['unit_price'],
            'capacity'      => $data['capacity'] ?? 0,
            'reorder_level' => $data['reorder_level'] ?? 10,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    /** Products at or below their reorder level, most urgent first. */
    public function lowStock(): array
    {
        $stmt = $this->db->query(
            'SELECT id, name, sku, stock_qty, reorder_level
               FROM products
              WHERE stock_qty <= reorder_level
              ORDER BY (stock_qty / NULLIF(reorder_level, 0)) ASC'
        );
        return $stmt->fetchAll();
    }

    /**
     * Adjust stock and record the movement in one transaction step.
     * Caller is responsible for wrapping related writes in a transaction.
     */
    public function adjustStock(int $id, int $changeQty, string $reason, ?string $reference = null): void
    {
        $stmt = $this->db->prepare(
            'UPDATE products SET stock_qty = stock_qty + :change WHERE id = :id'
        );
        $stmt->execute(['change' => $changeQty, 'id' => $id]);

        $log = $this->db->prepare(
            'INSERT INTO stock_movements (product_id, change_qty, reason, reference)
             VALUES (:product_id, :change_qty, :reason, :reference)'
        );
        $log->execute([
            'product_id' => $id,
            'change_qty' => $changeQty,
            'reason'     => $reason,
            'reference'  => $reference,
        ]);
    }
}
