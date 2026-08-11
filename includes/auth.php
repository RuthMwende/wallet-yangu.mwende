<?php
/** Session, CSRF, and authentication helpers for the local demo. */
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    // XAMPP's default session directory can be unavailable to the web-server
    // process. Keep local sessions in the project instead.
    $sessionDirectory = __DIR__ . '/../tmp/sessions';
    if (!is_dir($sessionDirectory) && !mkdir($sessionDirectory, 0775, true) && !is_dir($sessionDirectory)) {
        throw new RuntimeException('Unable to create the application session directory.');
    }
    session_save_path($sessionDirectory);
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

function wy_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function wy_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function wy_verify_csrf(): bool
{
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token']);
}

/**
 * Returns the logged-in Wallet Yangu account (real Denkim session data),
 * or null if nobody is logged in. Shape: email, level, session_key,
 * cookie, employer_email (only for level "8"), subscription_plan,
 * subscription_payment.
 */
function wy_current_user(): ?array
{
    return isset($_SESSION['denkim']) && is_array($_SESSION['denkim']) ? $_SESSION['denkim'] : null;
}

function wy_require_login(): void
{
    if (wy_current_user() === null) {
        header('Location: login.php');
        exit;
    }
}
