<?php
/**
 * Handles the public contact form.
 * Validates input server-side (never trust the client), stores the
 * message, and replies in JSON so the front-end fetch() call in
 * js/main.js can render a status message without a page reload.
 */

declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../includes/config.php';

function wy_respond(bool $success, string $message, int $status = 200): void
{
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    wy_respond(false, 'Invalid request method.', 405);
}

$name    = trim((string)($_POST['name'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$phone   = trim((string)($_POST['phone'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

$errors = [];

if (mb_strlen($name) < 2) {
    $errors[] = 'Enter your full name.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}
if ($phone !== '' && !preg_match('/^[0-9+\s-]{7,15}$/', $phone)) {
    $errors[] = 'Enter a valid phone number.';
}
if (mb_strlen($subject) < 3) {
    $errors[] = 'Tell us the topic of your message.';
}
if (mb_strlen($message) < 10) {
    $errors[] = 'Message should be at least 10 characters.';
}

if ($errors) {
    wy_respond(false, implode(' ', $errors), 422);
}

// Basic sanitisation for storage/display (PDO prepared statements
// already protect against SQL injection; this guards against
// stray markup if messages are ever rendered in an admin panel).
$name    = strip_tags($name);
$subject = strip_tags($subject);
$message = strip_tags($message);

$pdo = wy_get_db();

if ($pdo === null) {
    // Database unreachable — do not expose internals to the client.
    wy_respond(false, 'We could not save your message right now. Please try again shortly or email support@walletyangu.com directly.', 503);
}

try {
    wy_ensure_contact_table($pdo);

    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (name, email, phone, subject, message)
         VALUES (:name, :email, :phone, :subject, :message)'
    );
    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':phone'   => $phone !== '' ? $phone : null,
        ':subject' => $subject,
        ':message' => $message,
    ]);

    wy_respond(true, "Thanks, {$name} — your message has been received. Our team will reply within one business day.");
} catch (PDOException $e) {
    error_log('Wallet Yangu contact insert failed: ' . $e->getMessage());
    wy_respond(false, 'Something went wrong while saving your message. Please try again.', 500);
}
