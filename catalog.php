<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
start_session();

$page = max(1, (int) ($_GET['page'] ?? 1));
$svc  = App\Container::get()->catalogService();
$products = $svc->getPage($page, 10);
$pages    = $svc->pageCount(10);
$title    = 'Каталог';
require __DIR__ . '/templates/catalog.php';