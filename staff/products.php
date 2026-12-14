<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';
start_session();
require_employee();

$svc      = App\Container::get()->catalogService();
$products = $svc->getPage(1, 100);
$title    = 'Товары';
require __DIR__ . '/../templates/staff/products.php';