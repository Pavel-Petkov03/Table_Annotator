<?php
namespace App\Core;

class Auth {
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function check(): bool { return self::user() !== null; }
    public static function requireLogin(): void {
        if (!self::check()) { header('Location: /login'); exit; }
    }
    public static function login(array $user): void { $_SESSION['user'] = $user; }
    public static function logout(): void { session_destroy(); }
}
