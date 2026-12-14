<?php
declare(strict_types=1);
require __DIR__ . '/bootstrap.php';
start_session();

$email = (string) ($_SESSION['pending_email'] ?? '');
if ($email === '') redirect('register.php');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = (string) ($_POST['code'] ?? '');
    try {
        App\Container::get()->authService()->verify($email, $code);
        unset($_SESSION['pending_email']);
        flash_set('success', 'Email подтверждён. Войдите.');
        redirect('login.php');
    } catch (App\Exception\InvalidVerificationCode $e) {
        $errors['code'] = $e->getMessage();
    }
}

require __DIR__ . '/templates/verify.php';