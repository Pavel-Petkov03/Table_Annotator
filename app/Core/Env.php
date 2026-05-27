<?php
namespace App\Core;

class Env {
    public static function load(string $path): void {
        if (!file_exists($path)) return;
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) continue;
            [$key, $value] = array_pad(explode('=', $line, 2), 2, '');
            $value = trim($value, " \t\n\r\0\x0B\"");
            $_ENV[$key] = $value;
            putenv($key . '=' . $value);
        }
    }
    public static function get(string $key, string $default = ''): string {
        return $_ENV[$key] ?? getenv($key) ?: $default;
    }
}
