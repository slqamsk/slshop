<?php
declare(strict_types=1);
namespace App\Service;

use App\Exception\OutOfStock;
use App\Exception\ProductNotFound;
use App\Repository\CartRepository;
use App\Repository\ProductRepository;

class CartService
{
    public function __construct(
        private CartRepository    $cart,
        private ProductRepository $products,
    ) {}

    public function items(int $userId): array { return $this->cart->getItems($userId); }

    public function countItems(int $userId): int
    {
        $n = 0;
        foreach ($this->cart->getItems($userId) as $it) $n += (int) $it['quantity'];
        return $n;
    }

    public function total(array $items): string
    {
        $sum = 0.0;
        foreach ($items as $it) $sum += (float) $it['price'] * (int) $it['quantity'];
        return number_format($sum, 2, '.', '');
    }

    public function add(int $userId, int $productId, int $qty): void
    {
        if ($qty < 1) $qty = 1;
        $product = $this->products->findById($productId);
        if ($product === null) throw new ProductNotFound("Товар #{$productId} не найден");

        $existing = 0;
        foreach ($this->cart->getItems($userId) as $it) {
            if ((int) $it['product_id'] === $productId) $existing = (int) $it['quantity'];
        }
        if ($existing + $qty > (int) $product['stock']) {
            throw new OutOfStock($product['name']);
        }
        $this->cart->upsert($userId, $productId, $qty);
    }

    public function setQuantity(int $userId, int $productId, int $qty): void
    {
        if ($qty < 1) {
            $this->cart->remove($userId, $productId);
            return;
        }
        $product = $this->products->findById($productId);
        if ($product === null) throw new ProductNotFound("Товар #{$productId} не найден");
        if ($qty > (int) $product['stock']) throw new OutOfStock($product['name']);
        $this->cart->setQuantity($userId, $productId, $qty);
    }

    public function remove(int $userId, int $productId): void
    {
        $this->cart->remove($userId, $productId);
    }

    public function clear(int $userId): void { $this->cart->clear($userId); }
}