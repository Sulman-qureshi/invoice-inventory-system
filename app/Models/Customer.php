<?php
declare(strict_types=1);

final class Customer
{
    public function __construct(private PDO $db)
    {
    }

    public function all(): array
    {
        return $this->db
            ->query('SELECT id, name, email, phone, address FROM customers ORDER BY name ASC')
            ->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, email, phone, address FROM customers WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $customer = $stmt->fetch();
        return $customer === false ? null : $customer;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO customers (name, email, phone, address)
             VALUES (:name, :email, :phone, :address)'
        );
        $stmt->execute([
            'name'    => $data['name'],
            'email'   => $data['email'] ?? null,
            'phone'   => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE customers
                SET name = :name, email = :email, phone = :phone, address = :address
              WHERE id = :id'
        );
        return $stmt->execute([
            'id'      => $id,
            'name'    => $data['name'],
            'email'   => $data['email'] ?? null,
            'phone'   => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM customers WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
