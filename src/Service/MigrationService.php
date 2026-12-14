<?php
declare(strict_types=1);
namespace App\Service;

use PDO;
use RuntimeException;
use Throwable;

class MigrationService
{
    public function __construct(
        private PDO $pdo,
        private string $migrationsDir,
        private string $seedsDir,
    ) {}

    public function ensureSchemaTable(): void
    {
        $this->pdo->exec(<<<SQL
            CREATE TABLE IF NOT EXISTS schema_migrations (
                id SERIAL PRIMARY KEY,
                filename VARCHAR(255) NOT NULL UNIQUE,
                applied_at TIMESTAMPTZ NOT NULL DEFAULT now()
            )
        SQL);
    }

    public function appliedFiles(): array
    {
        $this->ensureSchemaTable();
        return $this->pdo->query('SELECT filename FROM schema_migrations')->fetchAll(PDO::FETCH_COLUMN);
    }

    public function pendingMigrations(): array
    {
        $applied = $this->appliedFiles();
        return array_values(array_filter(
            $this->listFiles($this->migrationsDir, ['sql']),
            fn($f) => !in_array($f, $applied, true)
        ));
    }

    public function pendingSeeds(): array
    {
        $applied = $this->appliedFiles();
        return array_values(array_filter(
            $this->listFiles($this->seedsDir, ['sql', 'php']),
            fn($f) => !in_array($f, $applied, true)
        ));
    }

    public function applyPendingMigrations(): array
    {
        $log = [];
        foreach ($this->pendingMigrations() as $file) {
            $this->run($this->migrationsDir . '/' . $file, $file, false);
            $log[] = $file;
        }
        return $log;
    }

    public function applyPendingSeeds(): array
    {
        $log = [];
        foreach ($this->pendingSeeds() as $file) {
            $this->run($this->seedsDir . '/' . $file, $file, true);
            $log[] = $file;
        }
        return $log;
    }

    private function run(string $path, string $name, bool $allowPhp): void
    {
        $this->pdo->beginTransaction();
        try {
            if ($allowPhp && str_ends_with($name, '.php')) {
                $pdo = $this->pdo;
                require $path;
            } else {
                $this->pdo->exec(file_get_contents($path));
            }
            $stmt = $this->pdo->prepare('INSERT INTO schema_migrations (filename) VALUES (?)');
            $stmt->execute([$name]);
            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw new RuntimeException("Failed: {$name}: {$e->getMessage()}", 0, $e);
        }
    }

    private function listFiles(string $dir, array $exts): array
    {
        $files = array_filter(
            scandir($dir),
            fn($f) => $f !== '.' && $f !== '..'
                && in_array(pathinfo($f, PATHINFO_EXTENSION), $exts, true)
        );
        sort($files);
        return array_values($files);
    }
}