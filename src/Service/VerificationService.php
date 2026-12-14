<?php
declare(strict_types=1);
namespace App\Service;

use App\Exception\InvalidVerificationCode;
use App\Repository\VerificationCodeRepository;
use DateTimeImmutable;

class VerificationService
{
    public function __construct(private VerificationCodeRepository $codes) {}

    /**
     * Генерирует 6-значный код и сохраняет его. Возвращает код
     * (в v01 — чтобы можно было показать на тестовой странице;
     * в реальном приложении код отправляют на email и не возвращают).
     */
    public function generate(string $email, string $purpose, int $ttlMinutes = 15): string
    {
        $code      = str_pad((string) random_int(0, 999_999), 6, '0', STR_PAD_LEFT);
        $expiresAt = new DateTimeImmutable("+{$ttlMinutes} minutes");
        $this->codes->create($email, $code, $purpose, $expiresAt);
        return $code;
    }

    /**
     * Проверяет код и помечает использованным. Кидает доменное исключение,
     * если код неверный, просрочен или уже использован.
     */
    public function consume(string $email, string $code, string $purpose): void
    {
        $row = $this->codes->findActive($email, $code, $purpose);
        if ($row === null) {
            throw new InvalidVerificationCode('Неверный или просроченный код');
        }
        $this->codes->markUsed((int) $row['id']);
    }
}