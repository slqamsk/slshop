<?php
declare(strict_types=1);
namespace App\Repository;

use PDO;

class UserRepository
{
    public function __construct(private PDO $pdo) {}

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $email, string $hash, string $name, string $role, bool $verified): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (email, password_hash, name, role, is_verified)
             VALUES (?, ?, ?, ?, ?) RETURNING id'
        );
        $stmt->execute([$email, $hash, $name, $role, $verified ? 'true' : 'false']);
        return (int) $stmt->fetchColumn();
    }

    public function setVerified(string $email): void
    {
        $stmt = $this->pdo->prepare('UPDATE users SET is_verified = TRUE WHERE email = ?');
        $stmt->execute([$email]);
    }
}