<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';

if (wy_current_user() !== null) {
    header('Location: account.php');
    exit;
}

$pageTitle = 'Create account — Wallet Yangu';
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= wy_escape($pageTitle) ?></title><link rel="stylesheet" href="css/style.css"></head>
<body class="auth-page"><?php require __DIR__ . '/includes/navbar.php'; ?>
<main class="auth-main"><section class="form-card auth-card"><span class="eyebrow">Get started</span><h1>Create your Wallet Yangu account</h1>
<p class="auth-intro">This site logs you in with your existing Wallet Yangu account — it doesn't issue new accounts itself. If you don't have one yet, sign up through the official Wallet Yangu app or service, then come back here and log in with those credentials.</p>
<p class="auth-switch">Already have an account? <a href="login.php" class="btn btn-cyan btn-block">Log in</a></p>
</section></main><?php require __DIR__ . '/includes/footer.php'; ?><script src="js/main.js"></script></body></html>
