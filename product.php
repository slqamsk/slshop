<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
start_session();

use App\Exception\OutOfStock;
use App\Exception\ProductNotFound;

$id = (int) ($_GET['id'] ?? 0);
$catalog = App\Container::get()->catalogService();
$error = null;

try {
    $product = $catalog->get($id);
} catch (ProductNotFound $e) {
    http_response_code(404);
    require __DIR__ . '/templates/404.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = require_login();
    $qty  = max(1, (int) ($_POST['quantity'] ?? 1));
    try {
        App\Container::get()->cartService()->add((int) $user['id'], $id, $qty);
        flash_set('success', 'Товар добавлен в корзину');
        redirect('cart.php');
    } catch (OutOfStock $e) {
        $error = 'Недостаточно на складе: ' . $e->getMessage();
    }
}

$title = $product['name'];
require __DIR__ . '/templates/product.php';