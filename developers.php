<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Developer API Reference - Wallet Yangu';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Public API reference for Wallet Yangu Denkim payment-request endpoints.">
  <title><?= wy_escape($pageTitle) ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="developers-page">
<?php require __DIR__ . '/includes/navbar.php'; ?>

<main>
  <section class="docs-hero">
    <div class="container docs-hero-grid">
      <div>
        <span class="eyebrow">Developer API</span>
        <h1>Build payment requests with Wallet Yangu.</h1>
        <p>Public reference documentation for authenticating merchant accounts, creating payment requests, and retrieving their status.</p>
        <div class="docs-hero-actions">
          <a class="btn btn-cyan" href="#authentication">Read the API reference</a>
          <a class="btn btn-ghost" href="#payment-requests">Payment requests</a>
        </div>
      </div>
      <div class="docs-base-url" aria-label="API base URL">
        <span>Base URL</span>
        <code>http://denkim.co.ke:6969/</code>
        <p>Responses are JSON. Use POST for credentials and payment creation; use GET to retrieve payment requests.</p>
      </div>
    </div>
  </section>

  <section class="docs-layout" id="authentication">
    <aside class="docs-sidebar" aria-label="API reference navigation">
      <p>API Reference</p>
      <a href="#authentication">Authentication</a>
      <a href="#login">Administrator login</a>
      <a href="#create-payment">Create payment request</a>
      <a href="#fetch-payment">Fetch payment requests</a>
      <a href="#responses">Responses and statuses</a>
      <a href="#merchant-details">Merchant account details</a>
      <a href="#merchant-payments">Merchant payments</a>
      <a href="#reverse-payment">Reverse merchant payment</a>
    </aside>

    <div class="docs-content">
      <section class="docs-section">
        <span class="eyebrow">Authentication</span>
        <h2>Start with an administrator session.</h2>
        <p>All documented endpoints require the platform API key in the <code>Authorization</code> header. Administrator login returns the <code>session_key</code> and encrypted session cookie required by subsequent requests.</p>
        <div class="docs-notice"><strong>Keep credentials private.</strong> Do not put API keys, passwords, session keys, or session cookies in browser-side JavaScript or public repositories.</div>
        <div class="docs-table-wrap">
          <table class="docs-table">
            <thead><tr><th>Header</th><th>Value</th><th>Required</th></tr></thead>
            <tbody>
              <tr><td><code>Authorization</code></td><td>Your Denkim API key</td><td>Yes</td></tr>
              <tr><td><code>Cookie</code></td><td>Session cookie from administrator login</td><td>Authenticated calls</td></tr>
              <tr><td><code>Content-Type</code></td><td><code>application/x-www-form-urlencoded</code></td><td>POST requests</td></tr>
            </tbody>
          </table>
        </div>
      </section>

      <section class="docs-section" id="login">
        <div class="endpoint-heading"><span class="method method-post">POST</span><h2>Administrator login</h2></div>
        <code class="endpoint-path">/denkimAPILogic/MainPackages.AdministratorLogin</code>
        <p>Authenticates a merchant or administrator account. Client-only records do not authenticate with this endpoint.</p>
        <div class="code-window docs-code-window">
          <div class="code-window-head"><span class="fname">cURL</span><button class="copy-btn" type="button">Copy</button></div>
          <pre>curl -X POST "http://denkim.co.ke:6969/denkimAPILogic/MainPackages.AdministratorLogin" \
  -H "Authorization: &lt;API_KEY&gt;" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  --data-urlencode "username=merchant@example.com" \
  --data-urlencode "password=&lt;PASSWORD&gt;"</pre>
        </div>
        <h3>Form parameters</h3>
        <div class="docs-table-wrap"><table class="docs-table"><thead><tr><th>Parameter</th><th>Type</th><th>Required</th><th>Description</th></tr></thead><tbody>
          <tr><td><code>username</code></td><td>Email</td><td>Yes</td><td>Administrator or merchant account email address.</td></tr>
          <tr><td><code>password</code></td><td>String</td><td>Yes</td><td>Account password. Send only with POST.</td></tr>
          <tr><td><code>player_id</code></td><td>String</td><td>No</td><td>Optional OneSignal push player ID.</td></tr>
        </tbody></table></div>
      </section>

      <section class="docs-section" id="payment-requests">
        <span class="eyebrow">Payment requests</span>
        <h2>Create, then poll for a decision.</h2>
        <p>A request remains <code>pending</code> until it is approved, canceled, or expires. Creating a duplicate pending request for the same sender and recipient pair reuses the existing request.</p>
      </section>

      <section class="docs-section" id="create-payment">
        <div class="endpoint-heading"><span class="method method-post">POST</span><h2>Create payment request</h2></div>
        <code class="endpoint-path">/denkimAPILogic/MainPackages.AdministratorCreatePaymentRequest</code>
        <p>Creates a pending KES payment request between two different registered accounts.</p>
        <div class="code-window docs-code-window">
          <div class="code-window-head"><span class="fname">cURL</span><button class="copy-btn" type="button">Copy</button></div>
          <pre>curl -X POST "http://denkim.co.ke:6969/denkimAPILogic/MainPackages.AdministratorCreatePaymentRequest" \
  -H "Authorization: &lt;API_KEY&gt;" \
  -H "Cookie: &lt;SESSION_COOKIE&gt;" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  --data-urlencode "session_key=&lt;SESSION_KEY&gt;" \
  --data-urlencode "from_email=merchant@example.com" \
  --data-urlencode "to_email=customer@example.com" \
  --data-urlencode "purpose=Order INV-1001" \
  --data-urlencode "amount=250"</pre>
        </div>
        <h3>Form parameters</h3>
        <div class="docs-table-wrap"><table class="docs-table"><thead><tr><th>Parameter</th><th>Type</th><th>Required</th><th>Description</th></tr></thead><tbody>
          <tr><td><code>session_key</code></td><td>String</td><td>Yes</td><td>Active session key returned by administrator login.</td></tr>
          <tr><td><code>from_email</code></td><td>Email</td><td>Yes</td><td>Registered requester account. Cannot equal <code>to_email</code>.</td></tr>
          <tr><td><code>to_email</code></td><td>Email</td><td>Yes</td><td>Registered payer account receiving the request.</td></tr>
          <tr><td><code>purpose</code></td><td>String</td><td>Yes</td><td>Non-empty payment reason.</td></tr>
          <tr><td><code>amount</code></td><td>Integer</td><td>Yes</td><td>Positive whole amount in KES. Decimals are not supported.</td></tr>
          <tr><td><code>Cookie_as_parameter</code></td><td>String</td><td>No</td><td>Encrypted session document returned at login.</td></tr>
        </tbody></table></div>
      </section>

      <section class="docs-section" id="fetch-payment">
        <div class="endpoint-heading"><span class="method method-get">GET</span><h2>Fetch payment requests</h2></div>
        <code class="endpoint-path">/denkimAPILogic/MainPackages.AdministratorFetchPaymentRequest</code>
        <p>Retrieves a business owner's payment requests by direction and lifecycle status. Use it after creation to detect approval.</p>
        <div class="code-window docs-code-window">
          <div class="code-window-head"><span class="fname">cURL</span><button class="copy-btn" type="button">Copy</button></div>
          <pre>curl -G "http://denkim.co.ke:6969/denkimAPILogic/MainPackages.AdministratorFetchPaymentRequest" \
  -H "Authorization: &lt;API_KEY&gt;" \
  -H "Cookie: &lt;SESSION_COOKIE&gt;" \
  --data-urlencode "session_key=&lt;SESSION_KEY&gt;" \
  --data-urlencode "as=from" \
  --data-urlencode "email=merchant@example.com" \
  --data-urlencode "status=pending" \
  --data-urlencode "limit=100" \
  --data-urlencode "skip=0" \
  --data-urlencode "sort_column=time_stamp" \
  --data-urlencode "sort_order=DESC"</pre>
        </div>
        <h3>Query parameters</h3>
        <div class="docs-table-wrap"><table class="docs-table"><thead><tr><th>Parameter</th><th>Required</th><th>Description</th></tr></thead><tbody>
          <tr><td><code>session_key</code></td><td>Yes</td><td>Active administrator session key.</td></tr>
          <tr><td><code>as</code></td><td>Yes</td><td><code>to</code> for received requests or <code>from</code> for requests you sent.</td></tr>
          <tr><td><code>email</code></td><td>Yes</td><td>Business owner account email address.</td></tr>
          <tr><td><code>status</code></td><td>Yes</td><td><code>pending</code>, <code>approved</code>, <code>canceled</code>, or <code>expired</code>.</td></tr>
          <tr><td><code>limit</code>, <code>skip</code></td><td>No</td><td>Pagination controls. Defaults documented as 1000 and 0.</td></tr>
          <tr><td><code>sort_column</code>, <code>sort_order</code></td><td>No</td><td>Sorting fields, for example <code>time_stamp</code> and <code>DESC</code>.</td></tr>
          <tr><td><code>phrase</code></td><td>No</td><td>Optional free-text search term.</td></tr>
        </tbody></table></div>
      </section>

      <section class="docs-section" id="responses">
        <span class="eyebrow">Responses</span>
        <h2>Check the response body, not just HTTP status.</h2>
        <p>Create-payment responses use a <code>check</code> flag and may return HTTP 200 even when the request was rejected.</p>
        <div class="docs-table-wrap"><table class="docs-table"><thead><tr><th><code>check</code></th><th><code>message</code></th><th>Meaning</th></tr></thead><tbody>
          <tr><td><code>true</code></td><td><code>Successful</code></td><td>A new pending request was created.</td></tr>
          <tr><td><code>true</code></td><td><code>You have pending payment requests with the recipient.</code></td><td>An existing pending request was reused.</td></tr>
          <tr><td><code>false</code></td><td><code>Your session has expired, please log in again</code></td><td>Create a fresh session before retrying.</td></tr>
          <tr><td><code>false</code></td><td><code>Invalid sender email.</code> or <code>Invalid recipient email.</code></td><td>The account is not registered for this request.</td></tr>
        </tbody></table></div>
      </section>

      <section class="docs-section" id="merchant-details">
        <div class="endpoint-heading"><span class="method method-get">GET</span><h2>Fetch merchant account details</h2></div>
        <code class="endpoint-path">https://api.denkiminsurance.com/denkimAPILogic/MainPackages.AdministratorFetchMerchantAccountDetailsByMerchantEmail</code>
        <p>Retrieves detailed account information and records for a merchant email address, with optional pagination, sorting, and phrase filtering.</p>
        <div class="docs-notice"><strong>Host note.</strong> This endpoint's supplied documentation uses <code>api.denkiminsurance.com</code>, unlike the <code>denkim.co.ke:6969</code> base URL used by the payment-request endpoints. Confirm the correct environment with Denkim before production use.</div>
        <div class="code-window docs-code-window">
          <div class="code-window-head"><span class="fname">cURL</span><button class="copy-btn" type="button">Copy</button></div>
          <pre>curl -G "https://api.denkiminsurance.com/denkimAPILogic/MainPackages.AdministratorFetchMerchantAccountDetailsByMerchantEmail" \
  -H "Accept: application/json" \
  --data-urlencode "session_key=&lt;SESSION_KEY&gt;" \
  --data-urlencode "email_address=merchant@example.com" \
  --data-urlencode "limit=40" \
  --data-urlencode "skip=0" \
  --data-urlencode "sort_column=national_id" \
  --data-urlencode "sort_order=desc"</pre>
        </div>
        <h3>Query parameters</h3>
        <div class="docs-table-wrap"><table class="docs-table"><thead><tr><th>Parameter</th><th>Required</th><th>Description</th></tr></thead><tbody>
          <tr><td><code>session_key</code></td><td>Yes</td><td>Session key token used to authorize the request.</td></tr>
          <tr><td><code>email_address</code></td><td>Yes</td><td>Email address of the merchant to retrieve.</td></tr>
          <tr><td><code>limit</code>, <code>skip</code></td><td>No</td><td>Pagination controls. The supplied example uses 40 and 0.</td></tr>
          <tr><td><code>sort_column</code>, <code>sort_order</code></td><td>No</td><td>Record sorting, for example <code>national_id</code> and <code>desc</code>.</td></tr>
          <tr><td><code>phrase</code></td><td>No</td><td>Optional text filter. Leave blank to return unfiltered results.</td></tr>
        </tbody></table></div>
        <h3>Successful response</h3>
        <div class="code-window docs-code-window">
          <div class="code-window-head"><span class="fname">application/json</span><button class="copy-btn" type="button">Copy</button></div>
          <pre>{
  "status": 200,
  "message": "Merchant account details fetched successfully",
  "data": {
    "merchant_info": {
      "email": "merchant@example.com",
      "national_id": "12345678",
      "account_status": "ACTIVE"
    },
    "pagination": { "limit": 40, "skip": 0, "total_count": 1 },
    "records": []
  }
}</pre>
        </div>
      </section>

      <section class="docs-section" id="merchant-payments">
        <div class="endpoint-heading"><span class="method method-get">GET</span><h2>Fetch merchant payments</h2></div>
        <code class="endpoint-path">https://api.denkiminsurance.com/denkimAPILogic/MainPackages.AdministratorFetchMerchantPaymentsAllEmail</code>
        <p>Retrieves payment transactions for a specified merchant account ID and email address. Results support pagination, sorting, and optional keyword searching.</p>
        <div class="docs-notice"><strong>Host note.</strong> This endpoint's supplied documentation uses <code>api.denkiminsurance.com</code>. Confirm the correct Denkim environment and authorization requirements before production use.</div>
        <div class="code-window docs-code-window">
          <div class="code-window-head"><span class="fname">cURL</span><button class="copy-btn" type="button">Copy</button></div>
          <pre>curl -G "https://api.denkiminsurance.com/denkimAPILogic/MainPackages.AdministratorFetchMerchantPaymentsAllEmail" \
  -H "Accept: application/json" \
  --data-urlencode "session_key=&lt;SESSION_KEY&gt;" \
  --data-urlencode "account_id=&lt;MERCHANT_ACCOUNT_ID&gt;" \
  --data-urlencode "email_address=merchant@example.com" \
  --data-urlencode "limit=40" \
  --data-urlencode "skip=0" \
  --data-urlencode "sort_column=time_stamp" \
  --data-urlencode "sort_order=desc"</pre>
        </div>
        <h3>Query parameters</h3>
        <div class="docs-table-wrap"><table class="docs-table"><thead><tr><th>Parameter</th><th>Required</th><th>Description</th></tr></thead><tbody>
          <tr><td><code>session_key</code></td><td>Yes</td><td>Session key token used to authorize the request.</td></tr>
          <tr><td><code>account_id</code></td><td>Yes</td><td>Unique identifier of the merchant account.</td></tr>
          <tr><td><code>email_address</code></td><td>Yes</td><td>Target merchant email address.</td></tr>
          <tr><td><code>limit</code>, <code>skip</code></td><td>No</td><td>Pagination controls. The supplied example uses 40 and 0.</td></tr>
          <tr><td><code>sort_column</code>, <code>sort_order</code></td><td>No</td><td>Sorting fields, for example <code>time_stamp</code> and <code>desc</code>.</td></tr>
          <tr><td><code>phrase</code></td><td>No</td><td>Optional keyword filter. Leave blank to return unfiltered results.</td></tr>
        </tbody></table></div>
        <h3>Successful response</h3>
        <div class="code-window docs-code-window">
          <div class="code-window-head"><span class="fname">application/json</span><button class="copy-btn" type="button">Copy</button></div>
          <pre>{
  "status": 200,
  "message": "Merchant payments fetched successfully",
  "data": {
    "account_id": "&lt;MERCHANT_ACCOUNT_ID&gt;",
    "email_address": "merchant@example.com",
    "pagination": { "limit": 40, "skip": 0, "total_count": 0 },
    "payments": []
  }
}</pre>
        </div>
      </section>

      <section class="docs-section" id="reverse-payment">
        <div class="endpoint-heading"><span class="method method-post">POST</span><h2>Reverse merchant payment</h2></div>
        <code class="endpoint-path">https://api.denkiminsurance.com/denkimAPILogic/MainPackages.AdminReversePaymentMerchantV2</code>
        <p>Reverses a completed payment for an item sold from stock under a specific merchant account.</p>
        <div class="docs-notice"><strong>Irreversible business action.</strong> Only expose this operation to authorized back-office users after confirming the payment and stock-item details. The supplied documentation sends parameters in the request query string.</div>
        <div class="code-window docs-code-window">
          <div class="code-window-head"><span class="fname">cURL</span><button class="copy-btn" type="button">Copy</button></div>
          <pre>curl -X POST "https://api.denkiminsurance.com/denkimAPILogic/MainPackages.AdminReversePaymentMerchantV2?session_key=&lt;SESSION_KEY&gt;&amp;item_id=&lt;SOLD_ITEM_ID&gt;&amp;email_address=merchant@example.com" \
  -H "Accept: application/json"</pre>
        </div>
        <h3>Query parameters</h3>
        <div class="docs-table-wrap"><table class="docs-table"><thead><tr><th>Parameter</th><th>Required</th><th>Description</th></tr></thead><tbody>
          <tr><td><code>session_key</code></td><td>Yes</td><td>Session key token used to authorize the request.</td></tr>
          <tr><td><code>item_id</code></td><td>Yes</td><td>Unique identifier of the sold stock item whose payment is being reversed.</td></tr>
          <tr><td><code>email_address</code></td><td>Yes</td><td>Email address of the merchant associated with the payment.</td></tr>
        </tbody></table></div>
        <h3>Successful response</h3>
        <div class="code-window docs-code-window">
          <div class="code-window-head"><span class="fname">application/json</span><button class="copy-btn" type="button">Copy</button></div>
          <pre>{
  "status": 200,
  "message": "Payment reversed successfully",
  "data": {
    "item_id": "&lt;SOLD_ITEM_ID&gt;",
    "email_address": "merchant@example.com",
    "reversal_status": "COMPLETED"
  }
}</pre>
        </div>
      </section>
    </div>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
<script src="js/main.js"></script>
</body>
</html>
