<?php
declare(strict_types=1);
namespace App\Service;

use App\Exception\OutOfStock;
use App\Exception\ValidationException;
use App\Repository\CartRepository;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use PDO;
use RuntimeException;
use Throwable;

class CheckoutService
{
    public function __construct(
        private PDO               $pdo,
        private CartRepository    $cart,
        private ProductRepository $products,
        private OrderRepository   $orders,
    ) {}

    public function checkout(
        int $userId,
        string $customerName,
        string $phone,
        string $address,
        string $delivery,
        string $payment
    ): int {
        $errors = [];
        if (trim($customerName) === '') $errors['customer_name'] = 'Укажите имя';
        if (trim($phone) === '')        $errors['phone']         = 'Укажите телефон';
        if (trim($address) === '')      $errors['address']       = 'Укажите адрес';
        if (!in_array($delivery, ['courier', 'pickup'], true)) $errors['delivery'] = 'Выберите доставку';
        if (!in_array($payment,  ['card', 'cash'],     true)) $errors['payment']  = 'Выберите оплату';
        if ($errors) throw new ValidationException($errors);

        $items = $this->cart->getItems($userId);
        if (!$items) throw new ValidationException(['cart' => 'Корзина пуста']);

        $total = 0.0;
        foreach ($items as $it) $total += (float) $it['price'] * (int) $it['quantity'];
        $totalStr = number_format($total, 2, '.', '');

        $this->pdo->beginTransaction();
        try {
            foreach ($items as $it) {
                $ok = $this->products->decreaseStock((int) $it['product_id'], (int) $it['quantity']);
                if (!$ok) throw new OutOfStock($it['name']);
            }
            $orderId = $this->orders->create(
                $userId, $customerName, $phone, $address, $delivery, $payment, $totalStr
            );
            foreach ($items as $it) {
                $this->orders->addItem(
                    $orderId, (int) $it['product_id'], (int) $it['quantity'], (string) $it['price']
                );
            }
            $this->cart->clear($userId);
            $this->pdo->commit();
            return $orderId;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function getOrder(int $orderId, int $userId): array
    {
        $order = $this->orders->findById($orderId);
        if ($order === null || (int) $order['user_id'] !== $userId) {
            throw new RuntimeException('Заказ не найден');
        }
        return ['order' => $order, 'items' => $this->orders->getItems($orderId)];
    }
}