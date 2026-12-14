<?php
declare(strict_types=1);

$hash = password_hash('password', PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    'INSERT INTO users (email, password_hash, name, role, is_verified)
     VALUES (?, ?, ?, ?, TRUE)
     ON CONFLICT (email) DO NOTHING'
);
$stmt->execute(['customer@test.local', $hash, 'Тестовый покупатель', 'customer']);
$stmt->execute(['employee@test.local', $hash, 'Тестовый сотрудник', 'employee']);