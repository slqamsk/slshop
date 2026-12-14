<?php
declare(strict_types=1);
namespace App\Repository;

use PDO;

class CartRepository
{
    public function __construct(private PDO $pdo) {}

    public function getItems(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT ci.product_id, ci.quantity, p.name, p.price, p.stock
               FROM cart_items ci
               JOIN products p ON p.id = ci.product_id
              WHERE ci.user_id = ?
              ORDER BY ci.id'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function upsert(int $userId, int $productId, int $quantity): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO cart_items (user_id, product_id, quantity)
             VALUES (?, ?, ?)
             ON CONFLICT (user_id, product_id)
             DO UPDATE SET quantity = cart_items.quantity + EXCLUDED.quantity'
        );
        $stmt->execute([$userId, $productId, $quantity]);
    }

    public function setQuantity(int $userId, int $productId, int $quantity): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?'
        );
        $stmt->execute([$quantity, $userId, $productId]);
    }

    public function remove(int $userId, int $productId): void
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM cart_items WHERE user_id = ? AND product_id = ?'
        );
        $stmt->execute([$userId, $productId]);
    }

    public function clear(int $userId): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM cart_items WHERE user_id = ?');
        $stmt->execute([$userId]);
    }
}