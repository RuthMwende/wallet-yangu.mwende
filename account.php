<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/denkim_client.php';

wy_require_login();
$user = wy_current_user();

/** @return array<int, array<string, mixed>> */
function wy_payment_rows(array $data): array
{
    foreach (['payment_requests', 'data', 'results', 'items'] as $key) {
        if (isset($data[$key]) && is_array($data[$key])) {
            $data = $data[$key];
            break;
        }
    }

    if (isset($data['from_email'])) {
        return [$data];
    }

    $rows = [];
    foreach ($data as $row) {
        if (is_array($row)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

$allowedDirections = ['from', 'to'];
$allowedStatuses = ['pending', 'approved', 'canceled', 'expired'];
$direction = (string) ($_GET['direction'] ?? 'from');
$status = (string) ($_GET['status'] ?? 'pending');
if (!in_array($direction, $allowedDirections, true)) {
    $direction = 'from';
}
if (!in_array($status, $allowedStatuses, true)) {
    $status = 'pending';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!wy_verify_csrf()) {
        $_SESSION['payment_flash'] = ['type' => 'error', 'message' => 'Your form session expired. Please try again.'];
    } elseif (($_POST['action'] ?? '') === 'logout') {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php');
        exit;
    } elseif (($_POST['action'] ?? '') === 'create_payment_request') {
        $recipient = trim((string) ($_POST['recipient_email'] ?? ''));
        $purpose = trim((string) ($_POST['purpose'] ?? ''));
        $amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $sessionKey = (string) ($user['session_key'] ?? '');
        $cookie = (string) ($user['cookie'] ?? '');

        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['payment_flash'] = ['type' => 'error', 'message' => 'Enter a valid recipient email address.'];
        } elseif ($purpose === '') {
            $_SESSION['payment_flash'] = ['type' => 'error', 'message' => 'Enter a purpose for this payment request.'];
        } elseif ($amount === false) {
            $_SESSION['payment_flash'] = ['type' => 'error', 'message' => 'Amount must be a whole number greater than zero.'];
        } elseif ($sessionKey === '' || $cookie === '') {
            $_SESSION['payment_flash'] = ['type' => 'error', 'message' => 'Your Denkim session is incomplete. Please log in again.'];
        } else {
            $client = new DenkimClient(DENKIM_API_BASE_URL, DENKIM_API_KEY);
            $result = $client->createPaymentRequest($sessionKey, $cookie, (string) $user['email'], $recipient, $purpose, $amount);
            $_SESSION['payment_flash'] = [
                'type' => $result['success'] ? 'success' : 'error',
                'message' => $result['success']
                    ? (($result['data']['message'] ?? 'Payment request created.') . ' You can follow its status below.')
                    : ($result['error'] ?? 'Could not create the payment request.'),
            ];
        }
    }

    header('Location: account.php?direction=' . rawurlencode($direction) . '&status=' . rawurlencode($status));
    exit;
}

$flash = $_SESSION['payment_flash'] ?? null;
unset($_SESSION['payment_flash']);
$requests = [];
$requestsError = null;
$sessionKey = (string) ($user['session_key'] ?? '');
$cookie = (string) ($user['cookie'] ?? '');
if ($sessionKey !== '' && $cookie !== '') {
    $client = new DenkimClient(DENKIM_API_BASE_URL, DENKIM_API_KEY);
    $result = $client->fetchPaymentRequests($sessionKey, $cookie, (string) $user['email'], $direction, $status, ['limit' => 100]);
    if ($result['success']) {
        $requests = wy_payment_rows($result['data'] ?? []);
    } else {
        $requestsError = $result['error'] ?? 'Could not load payment requests.';
    }
} else {
    $requestsError = 'Your Denkim session is incomplete. Please log in again.';
}

$pageTitle = 'My account - Wallet Yangu';
$planName = null;
if (is_array($user['subscription_plan'] ?? null)) {
    $planName = $user['subscription_plan']['plan_name'] ?? $user['subscription_plan']['name'] ?? null;
}
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= wy_escape($pageTitle) ?></title><link rel="stylesheet" href="css/style.css"></head>
<body class="auth-page"><?php require __DIR__ . '/includes/navbar.php'; ?>
<main class="auth-main account-main">
  <section class="form-card auth-card account-card">
    <span class="eyebrow">Account</span><h1>Welcome back</h1><p class="auth-intro">You're logged in with your Wallet Yangu account.</p>
    <div class="account-details"><span>Email address</span><strong><?= wy_escape((string) $user['email']) ?></strong></div>
    <?php if (!empty($user['level'])): ?><div class="account-details"><span>Account level</span><strong><?= wy_escape((string) $user['level']) ?></strong></div><?php endif; ?>
    <?php if (!empty($user['employer_email'])): ?><div class="account-details"><span>Employer</span><strong><?= wy_escape((string) $user['employer_email']) ?></strong></div><?php endif; ?>
    <?php if ($planName !== null): ?><div class="account-details"><span>Subscription plan</span><strong><?= wy_escape((string) $planName) ?></strong></div><?php endif; ?>
    <form method="post"><input type="hidden" name="csrf_token" value="<?= wy_escape(wy_csrf_token()) ?>"><input type="hidden" name="action" value="logout"><button class="btn btn-ghost btn-block" type="submit">Log out</button></form>
  </section>

  <section class="form-card payment-card" aria-labelledby="request-payment-title">
    <span class="eyebrow">Request payment</span><h2 id="request-payment-title">Create a payment request</h2><p>Request a whole-KES amount from another registered Wallet Yangu account.</p>
    <?php if (is_array($flash)): ?><div class="form-msg is-<?= wy_escape((string) $flash['type']) ?>"><?= wy_escape((string) $flash['message']) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= wy_escape(wy_csrf_token()) ?>"><input type="hidden" name="action" value="create_payment_request">
      <div class="field"><label for="recipient_email">Recipient email</label><input id="recipient_email" name="recipient_email" type="email" required placeholder="customer@example.com"></div>
      <div class="field"><label for="purpose">Purpose</label><input id="purpose" name="purpose" type="text" required maxlength="160" placeholder="Invoice payment"></div>
      <div class="field"><label for="amount">Amount (KES)</label><input id="amount" name="amount" type="number" required min="1" step="1" inputmode="numeric" placeholder="500"></div>
      <button class="btn btn-cyan btn-block" type="submit">Send payment request</button>
    </form>
  </section>

  <section class="form-card payment-card payment-list-card" aria-labelledby="payment-history-title">
    <div class="payment-list-heading"><div><span class="eyebrow">Payment requests</span><h2 id="payment-history-title"><?= $direction === 'from' ? 'Requests you sent' : 'Requests sent to you' ?></h2></div>
      <form class="payment-filters" method="get"><label>Direction <select name="direction"><option value="from"<?= $direction === 'from' ? ' selected' : '' ?>>Sent by me</option><option value="to"<?= $direction === 'to' ? ' selected' : '' ?>>Sent to me</option></select></label><label>Status <select name="status"><?php foreach ($allowedStatuses as $item): ?><option value="<?= $item ?>"<?= $status === $item ? ' selected' : '' ?>><?= ucfirst($item) ?></option><?php endforeach; ?></select></label><button class="btn btn-outline btn-sm" type="submit">Filter</button></form>
    </div>
    <?php if ($requestsError !== null): ?><div class="form-msg is-error"><?= wy_escape($requestsError) ?></div>
    <?php elseif ($requests === []): ?><p class="payment-empty">No <?= wy_escape($status) ?> requests found.</p>
    <?php else: ?><div class="payment-request-list"><?php foreach ($requests as $request): ?><article class="payment-request"><div><strong><?= wy_escape((string) ($request['purpose'] ?? 'Payment request')) ?></strong><span><?= wy_escape((string) ($direction === 'from' ? ($request['to_email'] ?? '') : ($request['from_email'] ?? ''))) ?></span></div><div class="payment-request-meta"><strong>KES <?= number_format((float) ($request['amount'] ?? 0), 0) ?></strong><span class="payment-status payment-status--<?= wy_escape((string) ($request['status'] ?? $status)) ?>"><?= wy_escape(ucfirst((string) ($request['status'] ?? $status))) ?></span></div></article><?php endforeach; ?></div><?php endif; ?>
  </section>
</main><?php require __DIR__ . '/includes/footer.php'; ?><script src="js/main.js"></script></body></html>
