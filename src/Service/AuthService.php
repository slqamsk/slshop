<?php
declare(strict_types=1);
namespace App\Service;

use App\Exception\InvalidCredentials;
use App\Exception\ValidationException;
use App\Repository\UserRepository;

class AuthService
{
    public function __construct(
        private UserRepository       $users,
        private VerificationService  $codes,
    ) {}

    /**
     * Регистрирует нового пользователя (role=customer, is_verified=false)
     * и генерирует код подтверждения с purpose='registration'.
     */
    public function register(string $email, string $password, string $name): void
    {
        $email = strtolower(trim($email));
        $name  = trim($name);
        $errors = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Некорректный email';
        }
        if (strlen($password) < 6) {
            $errors['password'] = 'Пароль должен быть не короче 6 символов';
        }
        if ($name === '') {
            $errors['name'] = 'Имя обязательно';
        }
        if (!isset($errors['email']) && $this->users->findByEmail($email) !== null) {
            $errors['email'] = 'Этот email уже зарегистрирован';
        }

        if ($errors) throw new ValidationException($errors);

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $this->users->create($email, $hash, $name, 'customer', false);
        $this->codes->generate($email, 'registration');
    }

    /**
     * Подтверждает email кодом из письма (в v01 — со служебной страницы).
     * После успеха выставляет is_verified=TRUE.
     */
    public function verify(string $email, string $code): void
    {
        $email = strtolower(trim($email));
        $this->codes->consume($email, trim($code), 'registration');
        $this->users->setVerified($email);
    }

    /**
     * Проверяет email+пароль и возвращает строку пользователя.
     * Требует подтверждённого email.
     */
    public function login(string $email, string $password): array
    {
        $email = strtolower(trim($email));
        $user  = $this->users->findByEmail($email);
        if ($user === null || !password_verify($password, $user['password_hash'])) {
            throw new InvalidCredentials('Неверный email или пароль');
        }
        if (!$user['is_verified']) {
            throw new InvalidCredentials('Подтвердите email перед входом');
        }
        return $user;
    }

    public function loginAsSession(array $user): void
    {
        $_SESSION['user'] = [
            'id'    => (int) $user['id'],
            'email' => $user['email'],
            'name'  => $user['name'],
            'role'  => $user['role'],
        ];
    }
}