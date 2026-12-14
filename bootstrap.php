<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) return;
    $rel  = substr($class, strlen($prefix));
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $rel) . '.php';
    if (is_file($file)) require $file;
});

function env(string $key): string {
    static $env = null;
    if ($env === null) $env = require __DIR__ . '/config/env.php';
    if (!array_key_exists($key, $env) || $env[$key] === '') {
        throw new RuntimeException("Missing env: {$key}");
    }
    return $env[$key];
}

function config(string $key): mixed {
    static $app = null;
    if ($app === null) $app = require __DIR__ . '/config/app.php';
    $val = $app;
    foreach (explode('.', $key) as $p) {
        if (!is_array($val) || !array_key_exists($p, $val)) {
            throw new RuntimeException("Unknown config: {$key}");
        }
        $val = $val[$p];
    }
    return $val;
}

function db(): PDO {
    static $pdo = null;
    return $pdo ??= require __DIR__ . '/config/db.php';
}

function url(string $path = ''): string {
    $base   = trim(config('base_path'), '/');
    $prefix = $base === '' ? '' : '/' . $base;
    return $prefix . '/' . ltrim($path, '/');
}

function start_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_set_cookie_params([
        'path'     => url(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_employee(): bool {
    $u = current_user();
    return $u !== null && $u['role'] === 'employee';
}

function flash_set(string $key, string $message): void {
    $_SESSION['_flash'][$key] = $message;
}

function flash_get(string $key): ?string {
    $v = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $v;
}

function redirect(string $to): never {
    if (!str_starts_with($to, 'http') && !str_starts_with($to, '/')) {
        $to = url($to);
    }
    header('Location: ' . $to);
    exit;
}

function require_employee(): void {
    if (!is_employee()) {
        http_response_code(403);
        echo 'Доступ запрещён';
        exit;
    }
}

function require_login(): array {
    $u = current_user();
    if (!$u) redirect('login.php');
    return $u;
}

function require_dev(): void {
    if (config('env') !== 'dev') {
        http_response_code(404);
        exit;
    }
}