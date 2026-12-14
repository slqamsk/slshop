<?php
declare(strict_types=1);
namespace App\Repository;

use PDO;

class OrderRepository
{
    public function __construct(private PDO $pdo) {}

    public function create(
        ?int $userId,
        string $customerName,
        string $phone,
        string $address,
        string $deliveryMethod,
        string $paymentMethod,
        string $total
    ): int {
        $stmt = $this->pdo->prepare(
            'INSERT INTO orders
                (user_id, customer_name, phone, address, delivery_method, payment_method, total)
             VALUES (?, ?, ?, ?, ?, ?, ?) RETURNING id'
        );
        $stmt->execute([
            $userId, $customerName, $phone, $address,
            $deliveryMethod, $paymentMethod, $total,
        ]);
        return (int) $stmt->fetchColumn();
    }

    public function addItem(int $orderId, int $productId, int $quantity, string $price): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$orderId, $productId, $quantity, $price]);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM orders WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getItems(int $orderId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT oi.product_id, oi.quantity, oi.price, p.name
               FROM order_items oi
               JOIN products p ON p.id = oi.product_id
              WHERE oi.order_id = ?
              ORDER BY oi.id'
        );
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
}