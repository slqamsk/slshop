<?php
declare(strict_types=1);
namespace App\Repository;

use PDO;

class ProductRepository
{
    public function __construct(private PDO $pdo) {}

    public function findAll(): array
    {
        return $this->pdo->query('SELECT * FROM products ORDER BY id')->fetchAll();
    }

    public function findPage(int $limit, int $offset): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM products ORDER BY id LIMIT ? OFFSET ?');
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll();
    }

    public function count(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $name, string $description, string $price, int $stock): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO products (name, description, price, stock)
             VALUES (?, ?, ?, ?) RETURNING id'
        );
        $stmt->execute([$name, $description, $price, $stock]);
        return (int) $stmt->fetchColumn();
    }

    public function update(int $id, string $name, string $description, string $price, int $stock): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE products
                SET name = ?, description = ?, price = ?, stock = ?, updated_at = now()
              WHERE id = ?'
        );
        $stmt->execute([$name, $description, $price, $stock, $id]);
    }

    public function updateStock(int $id, int $stock): void
    {
        $stmt = $this->pdo->prepare('UPDATE products SET stock = ?, updated_at = now() WHERE id = ?');
        $stmt->execute([$stock, $id]);
    }

    /**
     * Атомарный декремент с проверкой остатка.
     * Возвращает true, если удалось.
     */
    public function decreaseStock(int $id, int $qty): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE products SET stock = stock - ?, updated_at = now()
              WHERE id = ? AND stock >= ?'
        );
        $stmt->execute([$qty, $id, $qty]);
        return $stmt->rowCount() === 1;
    }
}