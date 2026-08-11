<?php
/** Site-wide footer. Included on every page. */
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand">
        <a href="index.php" class="brand">
          <span class="brand-mark">W</span>
          <span class="brand-word" style="color:#fff;">Wallet Yangu</span>
        </a>
        <p>A digital wallet and payment platform built for everyday spending, business collections, and everything in between.</p>
        <div class="footer-social">
          <a href="#" aria-label="X (Twitter)"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M3 3l18 18M21 3L3 21"/></svg></a>
          <a href="#" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v6M8 7v.01M12 16v-3.5c0-1.4 1-2.5 2.5-2.5S17 11 17 12.5V16"/></svg></a>
          <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17" cy="7" r="1"/></svg></a>
          <a href="#" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><rect x="3" y="6" width="18" height="12" rx="3"/><path d="M11 10l4 2-4 2z"/></svg></a>
        </div>
      </div>

      <div class="footer-col">
        <h5>Products</h5>
        <ul>
          <li><a href="index.php#wallet">Digital Wallet</a></li>
          <li><a href="index.php#payments">Merchant Payments</a></li>
          <li><a href="index.php#payments">QR Payments</a></li>
          <li><a href="index.php#wallet">Bill &amp; Airtime</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>Developers</h5>
        <ul>
          <li><a href="developers.php">API Reference</a></li>
          <li><a href="developers.php#authentication">Authentication</a></li>
          <li><a href="developers.php#payment-requests">Payment requests</a></li>
          <li><a href="index.php#pricing">API Pricing</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>Company</h5>
        <ul>
          <li><a href="#">About Wallet Yangu</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="index.php#faq">Support</a></li>
          <li><a href="index.php#contact">Contact</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>Newsletter</h5>
        <p style="font-size:.85rem;color:rgba(255,255,255,.55);">Product news, once a month. No spam.</p>
        <form class="newsletter">
          <input type="email" placeholder="you@email.com" required aria-label="Email for newsletter">
          <button type="submit">Subscribe</button>
        </form>
      </div>
    </div>

    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> Wallet Yangu. All rights reserved.</span>
      <div style="display:flex; gap:1.6rem;">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
      </div>
    </div>
  </div>
</footer>
