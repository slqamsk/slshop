<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
start_session();

use App\Exception\ProductNotFound;

$user = require_login();
$id   = (int) ($_GET['id'] ?? 0);

try {
    ['order' => $order, 'items' => $items] =
        App\Container::get()->checkoutService()->getOrder($id, (int) $user['id']);
} catch (RuntimeException $e) {
    http_response_code(404);
    require __DIR__ . '/templates/404.php';
    exit;
}

$title = 'Заказ оформлен';
require __DIR__ . '/templates/order-success.php';