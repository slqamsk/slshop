<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
start_session();

$svc      = App\Container::get()->catalogService();
$products = $svc->getPage(1, 5);
$title    = 'Главная';
require __DIR__ . '/templates/index.php';