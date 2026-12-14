<?php
declare(strict_types=1);
require __DIR__ . '/../bootstrap.php';
start_session();
require_employee();

use App\Exception\ProductNotFound;
use App\Exception\ValidationException;

$svc = App\Container::get()->catalogService();
$id  = (int) ($_GET['id'] ?? 0);

$form = ['name' => '', 'description' => '', 'price' => '0.00', 'stock' => 0];
$errors = [];

if ($id > 0) {
    try { $form = $svc->get($id); }
    catch (ProductNotFound $e) { http_response_code(404); require __DIR__ . '/../templates/404.php'; exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'name'        => (string) ($_POST['name'] ?? ''),
        'description' => (string) ($_POST['description'] ?? ''),
        'price'       => (string) ($_POST['price'] ?? '0'),
        'stock'       => (int)    ($_POST['stock'] ?? 0),
    ];
    try {
        if ($id > 0) {
            $svc->update($id, $form['name'], $form['description'], $form['price'], $form['stock']);
        } else {
            $svc->create($form['name'], $form['description'], $form['price'], $form['stock']);
        }
        redirect('products.php');
    } catch (ValidationException $e) {
        $errors = $e->errors();
    }
}

$title = $id > 0 ? 'Редактирование товара' : 'Новый товар';
require __DIR__ . '/../templates/staff/product-form.php';