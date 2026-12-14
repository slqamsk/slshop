<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
start_session();

use App\Exception\OutOfStock;
use App\Exception\ValidationException;

$user = require_login();
$cartSvc = App\Container::get()->cartService();
$items   = $cartSvc->items((int) $user['id']);
if (!$items) redirect('cart.php');

$errors = [];
$old = [
    'customer_name' => $user['name'],
    'phone'         => '',
    'address'       => '',
    'delivery'      => 'courier',
    'payment'       => 'card',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) $old[$k] = (string) ($_POST[$k] ?? '');
    try {
        $orderId = App\Container::get()->checkoutService()->checkout(
            (int) $user['id'],
            $old['customer_name'], $old['phone'], $old['address'],
            $old['delivery'], $old['payment']
        );
        redirect('order-success.php?id=' . $orderId);
    } catch (ValidationException $e) {
        $errors = $e->errors();
    } catch (OutOfStock $e) {
        $errors['cart'] = 'Товар закончился: ' . $e->getMessage();
    }
}

$total = $cartSvc->total($items);
$title = 'Оформление заказа';
require __DIR__ . '/templates/checkout.php';