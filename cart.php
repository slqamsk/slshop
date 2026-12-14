<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
start_session();

use App\Exception\OutOfStock;

$user = require_login();
$svc  = App\Container::get()->cartService();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    try {
        if ($action === 'update') {
            foreach (($_POST['quantity'] ?? []) as $pid => $qty) {
                $svc->setQuantity((int) $user['id'], (int) $pid, (int) $qty);
            }
        } elseif ($action === 'remove') {
            $svc->remove((int) $user['id'], (int) ($_POST['product_id'] ?? 0));
        }
        redirect('cart.php');
    } catch (OutOfStock $e) {
        $error = 'Недостаточно на складе: ' . $e->getMessage();
    }
}

$items = $svc->items((int) $user['id']);
$total = $svc->total($items);
$title = 'Корзина';
require __DIR__ . '/templates/cart.php';