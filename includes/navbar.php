<?php
/**
 * Sticky site navigation.
 * Included on every page — keep markup framework-free (vanilla HTML only).
 */
?>
<header class="navbar" id="navbar">
  <div class="container">
    <a href="index.php" class="brand" aria-label="Wallet Yangu home">
      <span class="brand-mark" aria-hidden="true">W</span>
      <span class="brand-word">Wallet Yangu</span>
    </a>

    <nav class="nav-links" aria-label="Primary">
      <a href="index.php#home" class="nav-link">Home</a>
      <a href="index.php#products" class="nav-link">Products</a>
      <a href="index.php#wallet" class="nav-link">Wallet</a>
      <a href="index.php#payments" class="nav-link">Payments</a>
      <a href="developers.php" class="nav-link">Developers</a>
      <a href="index.php#pricing" class="nav-link">Pricing</a>
      <a href="index.php#faq" class="nav-link">Support</a>
      <a href="index.php#contact" class="nav-link">Contact</a>
    </nav>

    <div class="nav-cta">
      <?php if (function_exists('wy_current_user') && wy_current_user()): ?>
        <a href="account.php" class="btn btn-cyan btn-sm">My account</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-ghost btn-sm">Log in</a>
        <a href="register.php" class="btn btn-cyan btn-sm">Create account</a>
      <?php endif; ?>
    </div>

    <button class="burger" id="burger" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobile-menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<div class="mobile-menu" id="mobile-menu">
  <a href="index.php#home">Home</a>
  <a href="index.php#products">Products</a>
  <a href="index.php#wallet">Wallet</a>
  <a href="index.php#payments">Payments</a>
  <a href="developers.php">Developers</a>
  <a href="index.php#pricing">Pricing</a>
  <a href="index.php#faq">Support</a>
  <a href="index.php#contact">Contact</a>
  <div class="nav-cta">
    <?php if (function_exists('wy_current_user') && wy_current_user()): ?>
      <a href="account.php" class="btn btn-cyan btn-sm">My account</a>
    <?php else: ?>
      <a href="login.php" class="btn btn-ghost btn-sm">Log in</a>
      <a href="register.php" class="btn btn-cyan btn-sm">Create account</a>
    <?php endif; ?>
  </div>
</div>
