<?php
declare(strict_types=1);

ini_set('display_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/bootstrap.php';
start_session();

if (current_user()) redirect('index.php');

$errors = [];
$old    = ['email' => '', 'name' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = (string) ($_POST['email']    ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $name     = (string) ($_POST['name']     ?? '');
    $old      = ['email' => $email, 'name' => $name];

    try {
        App\Container::get()->authService()->register($email, $password, $name);
        $_SESSION['pending_email'] = strtolower(trim($email));
        redirect('verify.php');
    } catch (App\Exception\ValidationException $e) {
        $errors = $e->errors();
    }
}

require __DIR__ . '/templates/register.php';