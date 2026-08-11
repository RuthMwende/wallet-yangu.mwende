<?php
/**
 * Wallet Yangu — main marketing page.
 * Vanilla PHP include structure: header/navbar and footer are shared
 * partials so every future page (wallet.php, developers.php, ...) can
 * reuse them without duplicating markup.
 */
$pageTitle = 'Wallet Yangu — A digital wallet built for how Kenya actually pays';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?></title>
<meta name="description" content="Wallet Yangu is a secure digital wallet and payment platform for sending money, collecting payments, and building on a developer-friendly API.">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="page-loader"><div class="loader-mark"></div></div>

<?php require __DIR__ . '/includes/navbar.php'; ?>

<!-- ============================== HERO ============================== -->
<section class="hero" id="home">
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow">Digital Wallet &amp; Payments</span>
      <h1>Every shilling, moving with a plan.</h1>
      <p class="lede">Wallet Yangu is a secure digital wallet and payment platform — send money, collect payments, pay bills, and reconcile it all from one ledger that never sleeps.</p>
      <div class="hero-cta">
        <a href="register.php" class="btn btn-cyan">Create account</a>
        <a href="#products" class="btn btn-ghost">Explore services</a>
      </div>
      <div class="hero-proof">
        <div><strong>2.4M+</strong><span>Wallets active</span></div>
        <div><strong>KES 38B</strong><span>Moved this year</span></div>
        <div><strong>99.98%</strong><span>Uptime, audited</span></div>
      </div>
    </div>

    <div class="dash" aria-hidden="true">
      <svg class="dash-svg" viewBox="0 0 600 560" preserveAspectRatio="none">
        <path class="runner-path" d="M120,60 C220,140 260,220 230,290 C200,360 120,380 160,440" />
        <path d="M120,60 C40,120 30,220 150,260" />
        <path d="M230,290 C320,300 400,270 480,90" />
        <path d="M160,440 C260,470 340,430 470,410" />
        <circle class="pulse-runner" r="4.5" />
      </svg>

      <div class="dash-card balance">
        <div class="label">Wallet Balance</div>
        <div class="value">KES 184,250.00</div>
        <div class="sub">▲ 12.4% this month</div>
      </div>

      <div class="dash-card qr">
        <div class="label">QR Payment</div>
        <div class="qr-box"></div>
      </div>

      <div class="dash-card txn">
        <div class="label">Recent Transactions</div>
        <ul>
          <li class="in"><span>Jellybox Studio</span><span>+2,400</span></li>
          <li class="out"><span>KPLC Bill</span><span>-1,180</span></li>
          <li class="in"><span>M. Wanjiru</span><span>+6,000</span></li>
        </ul>
      </div>

      <div class="dash-card request">
        <div class="label">Payment Request</div>
        <div class="value" style="font-size:1.05rem;">KES 9,500</div>
        <div class="sub">Sent to 3 contacts</div>
      </div>

      <div class="dash-card analytics">
        <div class="label">Revenue Analytics</div>
        <div class="dash-bars">
          <span style="height:40%"></span><span style="height:65%"></span>
          <span style="height:50%"></span><span style="height:85%"></span>
          <span style="height:60%"></span><span style="height:95%"></span>
        </div>
      </div>

      <div class="dash-card notif"></div>
    </div>
  </div>
</section>

<div class="thread"><span class="pulse-dot"></span></div>

<!-- ============================== FEATURES ============================== -->
<section class="section" id="products">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">What's inside</span>
      <h2>One wallet, built for the whole day</h2>
      <p>From splitting rent to collecting merchant payments, every feature is designed to feel instant and to reconcile itself.</p>
    </div>

    <div class="grid">
      <?php
      $features = [
        ['Digital Wallet', 'Hold, send, and receive money in a single balance that updates in real time.', 'M3 7h18M3 7v11a2 2 0 002 2h14a2 2 0 002-2V7M3 7l2-4h14l2 4"'],
        ['Send Money', 'Transfer to any Wallet Yangu user or bank account in seconds, day or night.', 'M5 12h14M13 6l6 6-6 6'],
        ['Receive Payments', 'Share a link, a QR code, or your Yangu tag to get paid without a card reader.', 'M12 5v14M5 12l7 7 7-7'],
        ['Merchant Payments', 'Accept payments at checkout with instant settlement to your business wallet.', 'M4 4h16v4H4zM4 10h16v10H4z'],
        ['QR Payments', 'Generate or scan a QR code for tap-free payments at any partner till.', 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM15 15h5v5h-5z'],
        ['Utility Payments', 'Pay electricity, water, and internet providers directly from your balance.', 'M13 2L4 14h6l-1 8 9-12h-6z'],
        ['Airtime Purchase', 'Top up any Kenyan network instantly, for yourself or someone else.', 'M6 2h8l4 4v16H6z'],
        ['Bill Payments', 'Schedule recurring bills so nothing is ever paid late again.', 'M3 4h18v4H3zM3 10h18v10H3z'],
        ['Transaction History', 'A searchable ledger of every shilling in and out, exportable anytime.', 'M4 6h16M4 12h10M4 18h16'],
        ['Secure Login', 'Biometric and two-factor sign-in keep your wallet locked to you alone.', 'M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z'],
        ['Barcode & QR Scanner', 'Built-in scanner reads any partner code without leaving the app.', 'M4 4h4v4H4zM16 4h4v4h-4zM4 16h4v4H4zM14 14h6v6h-6z'],
        ['Payment Receipts', 'Every transaction generates a shareable, timestamped digital receipt.', 'M6 2h12v20l-3-2-3 2-3-2-3 2z'],
      ];
      foreach ($features as $i => $f):
      ?>
      <article class="feature-card">
        <span class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"><path d="<?= $f[2] ?>"/></svg></span>
        <h4><?= htmlspecialchars($f[0]) ?></h4>
        <p><?= htmlspecialchars($f[1]) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================== WALLET DASHBOARD ============================== -->
<section class="section section--mist" id="wallet">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Your wallet</span>
      <h2>A dashboard that reads like a statement, not a spreadsheet</h2>
      <p>Balance, spending, and beneficiaries live on one screen, so you never have to dig for the number you actually need.</p>
    </div>

    <div class="panel">
      <ul class="panel-list">
        <li><b>01</b><span><strong style="color:#fff;">Monthly spending</strong> — tracked automatically by category, no manual tagging.</span></li>
        <li><b>02</b><span><strong style="color:#fff;">Income vs expenses</strong> — a running comparison so saving targets stay visible.</span></li>
        <li><b>03</b><span><strong style="color:#fff;">Linked accounts</strong> — connect bank accounts and cards for one-tap top-ups.</span></li>
        <li><b>04</b><span><strong style="color:#fff;">Saved beneficiaries</strong> — repeat payments to family or suppliers in two taps.</span></li>
      </ul>

      <div class="mini-dash">
        <div class="mini-dash-row">
          <div><span class="label">Current balance</span><span class="value">KES 184,250</span></div>
          <div style="text-align:right;"><span class="label">This month</span><span class="value" style="color:#F97316;">+12.4%</span></div>
        </div>
        <div class="chart-row">
          <span style="height:35%"></span><span style="height:55%"></span><span style="height:40%"></span>
          <span style="height:70%"></span><span style="height:50%"></span><span style="height:85%"></span>
          <span style="height:60%"></span><span style="height:95%"></span>
        </div>
        <div class="chart-legend"><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span><span>Jul</span><span>Aug</span><span>Sep</span></div>
        <div class="quick-actions">
          <button type="button">Send</button>
          <button type="button">Request</button>
          <button type="button">Pay bill</button>
          <button type="button">Top up</button>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="thread"><span class="pulse-dot" style="animation-delay:2s;"></span></div>

<!-- ============================== PAYMENT SOLUTIONS ============================== -->
<section class="section" id="payments">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Payment solutions</span>
      <h2>However money needs to move, there's a lane for it</h2>
      <p>Personal transfers and business collections run on the same rails, so switching between them never feels like switching apps.</p>
    </div>

    <div class="solutions-grid">
      <?php
      $solutions = [
        ['Business', 'Business Payments', 'Collect from customers, pay suppliers, and reconcile everything against one business wallet.', 'M4 4h16v16H4zM4 9h16'],
        ['Personal', 'Personal Payments', 'Split bills, pay rent, or send pocket money without ever touching cash.', 'M12 4a4 4 0 100 8 4 4 0 000-8zM4 20c0-4 4-6 8-6s8 2 8 6'],
        ['In-store', 'QR Code Payments', 'Print a static code once, or generate a dynamic one per transaction.', 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM15 15h5v5h-5z'],
        ['Online', 'Payment Links', 'Share a link over chat or email and get paid without a website.', 'M9 15l6-6M9 9h6v6'],
        ['Events', 'Event Ticket Payments', 'Sell tickets with built-in QR check-in at the door.', 'M4 8a2 2 0 002 2v4a2 2 0 00-2 2v2h16v-2a2 2 0 00-2-2v-4a2 2 0 002-2V6H4z'],
        ['Merchant', 'Merchant Collections', 'One till number, unlimited staff logins, and same-day settlement.', 'M3 10h18M5 10V6a2 2 0 012-2h10a2 2 0 012 2v4M5 10l1 10h12l1-10'],
      ];
      foreach ($solutions as $s):
      ?>
      <article class="solution-card">
        <span class="glyph"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"><path d="<?= $s[3] ?>"/></svg></span>
        <span class="tag"><?= htmlspecialchars($s[0]) ?></span>
        <h4><?= htmlspecialchars($s[1]) ?></h4>
        <p><?= htmlspecialchars($s[2]) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================== DEVELOPERS ============================== -->
<section class="section dev-section" id="developers">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Developer portal</span>
      <h2>Ship payments in an afternoon</h2>
      <p>A REST API with predictable JSON, PHP and JavaScript examples, and authentication that stays out of your way.</p>
    </div>

    <div class="panel" style="grid-template-columns: .9fr 1.3fr;">
      <div class="dev-copy">
        <ul class="panel-list">
          <li><b>→</b><span><strong style="color:#fff;">Authenticate</strong> with a bearer token scoped to your merchant account.</span></li>
          <li><b>→</b><span><strong style="color:#fff;">Create a payment request</strong> for any amount, in any currency you support.</span></li>
          <li><b>→</b><span><strong style="color:#fff;">Receive a webhook</strong> the instant a customer completes payment.</span></li>
          <li><b>→</b><span><strong style="color:#fff;">Reconcile</strong> against the same JSON your dashboard already renders.</span></li>
        </ul>
        <a href="developers.php" class="btn btn-cyan btn-sm">View API reference</a>
      </div>

      <div>
        <div class="dev-tabs" role="tablist">
          <button class="dev-tab is-active" data-target="tab-php" role="tab">PHP Integration</button>
          <button class="dev-tab" data-target="tab-js" role="tab">JavaScript Fetch</button>
          <button class="dev-tab" data-target="tab-rest" role="tab">REST Request</button>
          <button class="dev-tab" data-target="tab-json" role="tab">JSON Response</button>
        </div>

        <div class="code-window">
          <div class="code-window-head">
            <div class="code-dots"><span></span><span></span><span></span></div>
            <span class="fname" id="active-fname">create-payment.php</span>
            <button class="copy-btn" type="button">Copy</button>
          </div>

          <div class="code-tab-panel is-active" id="tab-php">
<pre>&lt;?php
<span class="tok-com">// Create a payment request with the Wallet Yangu SDK</span>
<span class="tok-key">$client</span> = <span class="tok-key">new</span> <span class="tok-fn">WalletYangu\Client</span>(<span class="tok-str">'sk_live_...'</span>);

<span class="tok-key">$payment</span> = <span class="tok-key">$client</span>-&gt;<span class="tok-fn">payments</span>-&gt;<span class="tok-fn">create</span>([
    <span class="tok-str">'amount'</span>      =&gt; 2500.00,
    <span class="tok-str">'currency'</span>    =&gt; <span class="tok-str">'KES'</span>,
    <span class="tok-str">'reference'</span>   =&gt; <span class="tok-str">'INV-2049'</span>,
    <span class="tok-str">'callback_url'</span> =&gt; <span class="tok-str">'https://yourapp.co.ke/webhooks/yangu'</span>,
]);

<span class="tok-key">echo</span> <span class="tok-key">$payment</span>-&gt;<span class="tok-fn">checkout_url</span>;</pre>
          </div>

          <div class="code-tab-panel" id="tab-js">
<pre><span class="tok-key">const</span> res = <span class="tok-key">await</span> <span class="tok-fn">fetch</span>(<span class="tok-str">'https://api.walletyangu.com/v1/payments'</span>, {
  method: <span class="tok-str">'POST'</span>,
  headers: {
    <span class="tok-str">'Authorization'</span>: <span class="tok-str">`Bearer ${TOKEN}`</span>,
    <span class="tok-str">'Content-Type'</span>: <span class="tok-str">'application/json'</span>
  },
  body: <span class="tok-fn">JSON.stringify</span>({
    amount: 2500.00,
    currency: <span class="tok-str">'KES'</span>,
    reference: <span class="tok-str">'INV-2049'</span>
  })
});

<span class="tok-key">const</span> payment = <span class="tok-key">await</span> res.<span class="tok-fn">json</span>();</pre>
          </div>

          <div class="code-tab-panel" id="tab-rest">
<pre><span class="tok-fn">POST</span> /v1/payments HTTP/1.1
Host: api.walletyangu.com
Authorization: Bearer sk_live_...
Content-Type: application/json

{
  <span class="tok-str">"amount"</span>: 2500.00,
  <span class="tok-str">"currency"</span>: <span class="tok-str">"KES"</span>,
  <span class="tok-str">"reference"</span>: <span class="tok-str">"INV-2049"</span>
}</pre>
          </div>

          <div class="code-tab-panel" id="tab-json">
<pre>{
  <span class="tok-str">"id"</span>: <span class="tok-str">"pay_9f21ac"</span>,
  <span class="tok-str">"status"</span>: <span class="tok-str">"pending"</span>,
  <span class="tok-str">"amount"</span>: 2500.00,
  <span class="tok-str">"currency"</span>: <span class="tok-str">"KES"</span>,
  <span class="tok-str">"reference"</span>: <span class="tok-str">"INV-2049"</span>,
  <span class="tok-str">"checkout_url"</span>: <span class="tok-str">"https://pay.walletyangu.com/pay_9f21ac"</span>,
  <span class="tok-str">"created_at"</span>: <span class="tok-str">"2026-07-28T09:14:02Z"</span>
}</pre>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================== STATS ============================== -->
<section class="section">
  <div class="container">
    <div class="stats-grid">
      <div class="stat"><span class="num" data-count="2400000">0</span><span class="cap">Active users</span></div>
      <div class="stat"><span class="num" data-count="86000">0</span><span class="cap">Registered merchants</span></div>
      <div class="stat"><span class="num" data-count="41200000">0</span><span class="cap">Transactions processed</span></div>
      <div class="stat"><span class="num" data-count="3800" data-suffix="M">0</span><span class="cap">Monthly payments (KES)</span></div>
      <div class="stat"><span class="num" data-count="912" data-suffix="M">0</span><span class="cap">API requests / month</span></div>
      <div class="stat"><span class="num" data-count="99.98" data-suffix="%">0</span><span class="cap">Platform uptime</span></div>
    </div>
  </div>
</section>

<div class="thread"><span class="pulse-dot" style="animation-delay:4s;"></span></div>

<!-- ============================== SECURITY ============================== -->
<section class="section section--mist">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Trust &amp; security</span>
      <h2>Built to be boring about safety</h2>
      <p>The most exciting thing about your money should be what you do with it — not whether it's safe.</p>
    </div>

    <div class="security-grid">
      <?php
      $security = [
        ['Encrypted Transactions', 'Every transfer is encrypted in transit and at rest with rotating keys.'],
        ['Secure Authentication', 'Biometric login and device binding stop access from unrecognised phones.'],
        ['Fraud Protection', 'Behavioural monitoring flags unusual activity before money moves.'],
        ['User Verification', 'KYC checks confirm every wallet belongs to a real, verified person.'],
        ['Data Privacy', 'Your data is never sold, and is shared only where the law requires it.'],
        ['Reliable Infrastructure', 'Redundant systems across regions keep the wallet available around the clock.'],
      ];
      foreach ($security as $i => $s):
      ?>
      <article class="security-card">
        <span class="num-mark"><?= str_pad((string)($i+1), 2, '0', STR_PAD_LEFT) ?></span>
        <h4><?= htmlspecialchars($s[0]) ?></h4>
        <p><?= htmlspecialchars($s[1]) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================== TESTIMONIALS ============================== -->
<section class="section">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Customers</span>
      <h2>Trusted by people who move money for a living</h2>
    </div>

    <div class="testimonial-wrap">
      <button class="testi-arrow prev" aria-label="Previous testimonial">‹</button>
      <button class="testi-arrow next" aria-label="Next testimonial">›</button>

      <?php
      $testimonials = [
        ['★★★★★', 'Settlement used to take a day. Now it clears while the customer is still at the till.', 'AN', 'Achieng Nyawira', 'Owner, Jellybox Studio'],
        ['★★★★★', 'The API docs were clear enough that I shipped payments before lunch.', 'DK', 'David Kiplangat', 'Backend Engineer'],
        ['★★★★★', 'Our whole finance team finally looks at one dashboard instead of five statements.', 'FW', 'Faith Wambui', 'Finance Lead, Retail SME'],
      ];
      foreach ($testimonials as $i => $t):
      ?>
      <div class="testimonial-slide<?= $i === 0 ? ' is-active' : '' ?>">
        <div class="stars"><?= $t[0] ?></div>
        <p>&ldquo;<?= htmlspecialchars($t[1]) ?>&rdquo;</p>
        <div class="testimonial-person">
          <span class="avatar"><?= htmlspecialchars($t[2]) ?></span>
          <span class="who"><strong><?= htmlspecialchars($t[3]) ?></strong><span><?= htmlspecialchars($t[4]) ?></span></span>
        </div>
      </div>
      <?php endforeach; ?>

      <div class="testimonial-dots">
        <?php foreach ($testimonials as $i => $t): ?>
        <button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" aria-label="Show testimonial <?= $i+1 ?>"></button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ============================== PRICING ============================== -->
<section class="section section--mist" id="pricing">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Pricing</span>
      <h2>Simple plans for people and platforms</h2>
      <p>No setup fees. Upgrade, downgrade, or cancel any time.</p>
    </div>

    <div class="pricing-grid">
      <div class="price-card">
        <h3>Personal</h3>
        <p style="color:var(--slate);font-size:.88rem;">For everyday spending and transfers.</p>
        <div class="price">Free<span> / forever</span></div>
        <ul class="plan-feat">
          <li><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>Unlimited transfers to Wallet Yangu users</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>QR payments &amp; payment links</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>Bill and airtime payments</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>Standard transaction history</li>
        </ul>
        <a href="register.php" class="btn btn-outline btn-block">Create account</a>
      </div>

      <div class="price-card is-featured">
        <span class="badge">Most popular</span>
        <h3>Business</h3>
        <p style="font-size:.88rem;">For merchants collecting daily payments.</p>
        <div class="price">1.5%<span> / transaction</span></div>
        <ul class="plan-feat">
          <li><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" style="stroke:#F97316;"><path d="M20 6L9 17l-5-5"/></svg>Everything in Personal</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" style="stroke:#F97316;"><path d="M20 6L9 17l-5-5"/></svg>Same-day settlement to bank</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" style="stroke:#F97316;"><path d="M20 6L9 17l-5-5"/></svg>Multi-staff till access</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" style="stroke:#F97316;"><path d="M20 6L9 17l-5-5"/></svg>Revenue analytics dashboard</li>
        </ul>
        <a href="register.php" class="btn btn-cyan btn-block">Start collecting</a>
      </div>

      <div class="price-card">
        <h3>Developer</h3>
        <p style="color:var(--slate);font-size:.88rem;">For platforms building on the API.</p>
        <div class="price">Custom<span> / volume</span></div>
        <ul class="plan-feat">
          <li><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>Full REST API &amp; webhooks</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>Sandbox with test wallets</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>Dedicated integration support</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>Volume-based pricing tiers</li>
        </ul>
        <a href="#contact" class="btn btn-outline btn-block">Talk to sales</a>
      </div>
    </div>
  </div>
</section>

<!-- ============================== FAQ ============================== -->
<section class="section" id="faq">
  <div class="container">
    <div class="section-head center">
      <span class="eyebrow">Support</span>
      <h2>Questions, answered</h2>
    </div>

    <div class="faq-list">
      <?php
      $faqs = [
        ['Is Wallet Yangu regulated?', 'Yes. Wallet Yangu operates under Kenyan e-money regulations, with customer funds held in a safeguarded settlement account.'],
        ['How fast do transfers arrive?', 'Transfers between Wallet Yangu users are instant. Bank withdrawals typically settle the same business day.'],
        ['What does it cost to accept payments?', 'Personal accounts are free. Business accounts pay a flat 1.5% per transaction, with no monthly fee.'],
        ['Can I use Wallet Yangu without a smartphone?', 'Yes — USSD access covers balance checks, transfers, and bill payments on any handset.'],
        ['How do I integrate the API?', 'Create a developer account, generate a sandbox key from the Developers section, and follow the PHP or JavaScript examples above.'],
      ];
      foreach ($faqs as $i => $f):
      ?>
      <div class="faq-item">
        <button class="faq-q" aria-expanded="false">
          <span><?= htmlspecialchars($f[0]) ?></span>
          <span class="plus"></span>
        </button>
        <div class="faq-a"><p><?= htmlspecialchars($f[1]) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================== CONTACT ============================== -->
<section class="section section--mist" id="contact">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Contact</span>
      <h2>Talk to the Wallet Yangu team</h2>
      <p>Questions about your account, a business integration, or the API — send a message and we'll route it to the right team.</p>
    </div>

    <div class="contact-grid">
      <ul class="contact-info">
        <li>
          <span class="ci-icon"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"><path d="M4 4h16v16H4zM4 6l8 6 8-6"/></svg></span>
          <div><strong>Email</strong><span>support@walletyangu.com</span></div>
        </li>
        <li>
          <span class="ci-icon"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1.9.3 1.8.6 2.7a2 2 0 01-.4 2.1L8 9.9a16 16 0 006 6l1.4-1.3a2 2 0 012.1-.4c.9.3 1.8.5 2.7.6a2 2 0 011.8 2z"/></svg></span>
          <div><strong>Phone</strong><span>+254 700 000 000</span></div>
        </li>
        <li>
          <span class="ci-icon"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"><path d="M12 22s8-7.5 8-13a8 8 0 10-16 0c0 5.5 8 13 8 13z"/><circle cx="12" cy="9" r="2.5"/></svg></span>
          <div><strong>Office</strong><span>Mombasa Road, Nairobi, Kenya</span></div>
        </li>
        <li>
          <span class="ci-icon"><svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg></span>
          <div><strong>Support hours</strong><span>Mon–Sat, 7am–9pm EAT</span></div>
        </li>
      </ul>

      <div class="form-card">
        <div class="form-msg"></div>
        <form id="contact-form" action="api/contact.php" method="POST" novalidate>
          <div class="form-row">
            <div class="field">
              <label for="name">Full name</label>
              <input type="text" id="name" name="name" required minlength="2" placeholder="Jane Wanjiku">
              <span class="error">Enter your full name.</span>
            </div>
            <div class="field">
              <label for="email">Email address</label>
              <input type="email" id="email" name="email" required placeholder="jane@email.com">
              <span class="error">Enter a valid email address.</span>
            </div>
          </div>
          <div class="form-row">
            <div class="field">
              <label for="phone">Phone (optional)</label>
              <input type="tel" id="phone" name="phone" placeholder="+254 7XX XXX XXX">
              <span class="error">Enter a valid phone number.</span>
            </div>
            <div class="field">
              <label for="subject">Subject</label>
              <input type="text" id="subject" name="subject" required minlength="3" placeholder="Business account setup">
              <span class="error">Tell us the topic of your message.</span>
            </div>
          </div>
          <div class="field">
            <label for="message">Message</label>
            <textarea id="message" name="message" required minlength="10" placeholder="Tell us a bit more about what you need..."></textarea>
            <span class="error">Message should be at least 10 characters.</span>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Send message</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

<script src="js/main.js"></script>
</body>
</html>
