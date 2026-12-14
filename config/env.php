<?php
declare(strict_types=1);

return (function (): array {
    $path = __DIR__ . '/.env';
    if (!is_file($path)) {
        throw new RuntimeException("config/.env not found");
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES);
    $env = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        $pos = strpos($line, '=');
        if ($pos === false) {
            throw new RuntimeException("Invalid line in .env: {$line}");
        }
        $key = trim(substr($line, 0, $pos));
        $val = trim(substr($line, $pos + 1));
        if (strlen($val) >= 2 && ($val[0] === '"' || $val[0] === "'") && $val[strlen($val)-1] === $val[0]) {
            $val = substr($val, 1, -1);
        }
        $env[$key] = $val;
    }
    return $env;
})();