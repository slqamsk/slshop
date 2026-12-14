<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
start_session();

if (current_user()) redirect('index.php');

$error = null;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = (string) ($_POST['email']    ?? '');
    $password = (string) ($_POST['password'] ?? '');
    try {
        $svc  = App\Container::get()->authService();
        $user = $svc->login($email, $password);
        $svc->loginAsSession($user);
        redirect('index.php');
    } catch (App\Exception\InvalidCredentials $e) {
        $error = $e->getMessage();
    }
}

require __DIR__ . '/templates/login.php';