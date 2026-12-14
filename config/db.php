<?php
declare(strict_types=1);

$dsn = sprintf(
    'pgsql:host=%s;dbname=%s',
    env('DB_HOST'),
    env('DB_NAME'),
);

return new PDO($dsn, env('DB_USER'), env('DB_PASSWORD'), [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]);