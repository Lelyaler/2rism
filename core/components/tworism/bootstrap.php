<?php

declare(strict_types=1);

if (!defined('TWORISM_BOOTSTRAPPED')) {
    define('TWORISM_BOOTSTRAPPED', true);

    spl_autoload_register(static function (string $class): void {
        $prefix = 'Tworism\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }
        $relative = substr($class, strlen($prefix));
        $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require_once $file;
        }
    });
}

if (!function_exists('tworism_csrf_token')) {
    function tworism_csrf_token(): string
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            @session_start();
        }
        if (empty($_SESSION['tworism_csrf'])) {
            $_SESSION['tworism_csrf'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['tworism_csrf'];
    }
}

if (!function_exists('tworism_verify_csrf')) {
    function tworism_verify_csrf(?string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            @session_start();
        }
        $expected = $_SESSION['tworism_csrf'] ?? '';
        return is_string($token) && $expected !== '' && hash_equals($expected, $token);
    }
}

if (!function_exists('tworism_esc')) {
    function tworism_esc(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
