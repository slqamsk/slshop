<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';
start_session();
require_employee();

use App\Exception\ValidationException;

$svc = App\Container::get()->catalogService();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        foreach (($_POST['stock'] ?? []) as $pid => $qty) {
            $svc->updateStock((int) $pid, (int) $qty);
        }
        flash_set('success', 'Остатки обновлены');
        redirect('stock.php');
    } catch (ValidationException $e) {
        $error = implode('; ', $e->errors());
    }
}

$products = $svc->getPage(1, 100);
$title    = 'Остатки';
require __DIR__ . '/../templates/staff/stock.php';