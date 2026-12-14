<?php
declare(strict_types=1);

session_start();

function e(mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

function require_login(): array {
    if (empty($_SESSION['user'])) {
        redirect('/CareerConnect/login.php');
    }
    return $_SESSION['user'];
}

function require_role(string $role): array {
    $user = require_login();
    if (($user['role'] ?? '') !== $role) {
        redirect('/CareerConnect/index.php');
    }
    return $user;
}

function flash(string $key, ?string $message = null): ?string {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Invalid security token.');
    }
}

function post(string $key, string $default = ''): string {
    return trim((string) ($_POST[$key] ?? $default));
}

function reference_number(string $prefix): string {
    return $prefix . '-' . strtoupper(bin2hex(random_bytes(5)));
}
