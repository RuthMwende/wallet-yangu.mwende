# Wallet Yangu — Premium Fintech Redesign

A from-scratch rebuild of Wallet Yangu using **only** HTML5, CSS3, vanilla ES6
JavaScript, PHP 8+, and MySQL — no frameworks, no jQuery.

## Design direction

- **Palette** — deep navy (`#0A1730`) grounded pages with a bright cyan pulse
  (`#00D9E9`) as the single accent, on white and light-mist backgrounds.
- **Type** — Space Grotesk (display), Inter (body), IBM Plex Mono (ledger
  numbers, code).
- **Signature element — "The Ledger Thread"**: a live cyan current that
  strings the hero dashboard cards together (see the moving dot in the SVG
  behind the mockup), then resurfaces as a slim animated divider between
  sections — the visual idea that money is always in motion through the
  product, not sitting still in a screenshot.

## Structure

```
wallet-yangu/
├── index.php              Home page — every section from the brief
├── includes/
│   ├── navbar.php         Shared sticky navigation
│   ├── footer.php         Shared footer
│   └── config.php         PDO connection + contact_messages table setup
├── api/
│   └── contact.php        Validates & stores the contact form (JSON API)
├── css/
│   └── style.css          All design tokens, layout, components, animations
├── js/
│   └── main.js            Nav, mobile menu, reveals, counters, tabs,
│                           carousel, FAQ accordion, contact form fetch()
└── README.md
```

## Running locally

1. Point Apache/Nginx + PHP 8 at this folder, or run PHP's built-in server:
   ```
   php -S localhost:8000
   ```
2. Update the database credentials in `includes/config.php` (`DB_HOST`,
   `DB_NAME`, `DB_USER`, `DB_PASS`). The application creates the configured
   database and tables automatically when the MySQL user has `CREATE`
   privileges. Alternatively, import `database.sql` in phpMyAdmin.
3. Open `http://localhost:8000/index.php`.

If the database isn't reachable, the contact form still validates on the
client and server, and returns a friendly JSON error instead of a PHP
warning — nothing on the page breaks.

## Notes for extending

- Add new pages (e.g. `wallet.php`, `developers.php`) by including
  `includes/navbar.php` and `includes/footer.php` the same way `index.php`
  does, so navigation and footer stay in sync everywhere.
- All icons are inline SVG (no icon font/library), so they inherit color
  from CSS and stay crisp at any size.
- Section IDs (`#products`, `#wallet`, `#payments`, `#developers`,
  `#pricing`, `#faq`, `#contact`) match the nav links in `navbar.php`.
