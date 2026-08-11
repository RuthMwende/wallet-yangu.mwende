<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/denkim_client.php';

if (wy_current_user() !== null) { header('Location: account.php'); exit; }
$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (!wy_verify_csrf()) {
        $error = 'Your form session expired. Please try again.';
    } else {
        $client = new DenkimClient(DENKIM_API_BASE_URL, DENKIM_API_KEY);
        $result = $client->login($email, $password);

        if ($result['success']) {
            $data = $result['data'];
            session_regenerate_id(true);
            $_SESSION['denkim'] = [
                'email' => $email,
                'level' => $data['level'] ?? null,
                'session_key' => $data['session_key'] ?? null,
                'cookie' => $data['Cookie_as_parameter'] ?? null,
                'employer_email' => $data['employer_email'] ?? null,
                'subscription_plan' => $data['subscription_plan'] ?? null,
                'subscription_payment' => $data['subscription_payment'] ?? null,
            ];
            header('Location: account.php');
            exit;
        }

        $error = $result['error'] ?? 'Invalid email address or password.';
    }
}
$pageTitle = 'Log in — Wallet Yangu';
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= wy_escape($pageTitle) ?></title><link rel="stylesheet" href="css/style.css"></head>
<body class="auth-page"><?php require __DIR__ . '/includes/navbar.php'; ?>
<main class="auth-main"><section class="form-card auth-card"><span class="eyebrow">Welcome back</span><h1>Log in to Wallet Yangu</h1><p class="auth-intro">Use your real Wallet Yangu account email and password.</p>
<?php if ($error): ?><div class="form-msg is-error"><?= wy_escape($error) ?></div><?php endif; ?>
<form method="post" novalidate><input type="hidden" name="csrf_token" value="<?= wy_escape(wy_csrf_token()) ?>">
<div class="field"><label for="email">Email address</label><input id="email" type="email" name="email" autocomplete="email" value="<?= wy_escape($email) ?>" required></div>
<div class="field"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required></div>
<button class="btn btn-cyan btn-block" type="submit">Log in</button></form><p class="auth-switch">Don't have a Wallet Yangu account yet? <a href="register.php">Learn how to get one</a></p>
</section></main><?php require __DIR__ . '/includes/footer.php'; ?><script src="js/main.js"></script></body></html>
