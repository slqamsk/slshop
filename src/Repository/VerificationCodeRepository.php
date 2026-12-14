<?php
declare(strict_types=1);
namespace App\Repository;

use DateTimeInterface;
use PDO;

class VerificationCodeRepository
{
    public function __construct(private PDO $pdo) {}

    public function create(string $email, string $code, string $purpose, DateTimeInterface $expiresAt): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO verification_codes (email, code, purpose, expires_at) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$email, $code, $purpose, $expiresAt->format('Y-m-d H:i:sP')]);
    }

    public function findActive(string $email, string $code, string $purpose): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM verification_codes
              WHERE email = ? AND code = ? AND purpose = ?
                AND used_at IS NULL AND expires_at > now()
              ORDER BY id DESC LIMIT 1'
        );
        $stmt->execute([$email, $code, $purpose]);
        return $stmt->fetch() ?: null;
    }

    public function markUsed(int $id): void
    {
        $stmt = $this->pdo->prepare('UPDATE verification_codes SET used_at = now() WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function recent(int $limit = 50): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT email, code, purpose, created_at, expires_at, used_at
               FROM verification_codes
              ORDER BY id DESC LIMIT ?'
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}