# WooCommerce Accessibility Auto-Fixer by AmazingPlugins

One-click WCAG 2.1 AA compliance fixes for WooCommerce stores. Automatically detects and fixes missing alt text, keyboard navigation traps, focus indicators, form labels, color contrast, heading hierarchy, and ARIA landmark issues.

## Requirements

- WordPress 5.8+
- PHP 7.4+ (8.x recommended)
- WooCommerce 7.0+

## Installation

1. Upload the plugin to `/wp-content/plugins/woocommerce-accessibility-fixer/`
2. Activate through the WordPress Plugins screen
3. Navigate to **WooCommerce → WCAG Auto-Fix**
4. Run your first scan and apply fixes

## Security

- All AJAX endpoints verify a WordPress nonce (`wp_verify_nonce`)
- All REST API endpoints authenticate via `current_user_can('manage_options')` **and** verify the REST nonce
- All form inputs are sanitised (`sanitize_key`, `sanitize_text_field`, `wp_strip_all_tags`, `wp_kses`)
- All outputs are escaped (`esc_html`, `esc_attr`, `esc_url`, `esc_html_e`)
- No `eval()`, `shell_exec()`, `passthru()`, or any code-execution vectors
- All database operations use `$wpdb->prepare()` or `dbDelta()` with parameterised queries
- Capability checks (`manage_options`) guard every privileged action
- CSRF protection on all admin actions via nonce tokens

## Architecture

- Follows [WordPress Plugin Handbook](https://developer.wordpress.org/plugins/) best practices
- PSR-4 autoloading, strict types in every file
- Proper action/filter hooks (no core hacks)
- HPOS (High-Performance Order Storage) compatible — uses `wc_get_products()` which respects WooCommerce order storage settings
- Custom tables created safely via `dbDelta()` on activation
- Transients used for scan results with automatic expiration
- Fixer revert methods properly remove registered hooks

## Code Quality

```bash
# Install dependencies
composer install

# Run PHPCS (WordPress coding standards)
composer cs

# Auto-fix coding standards
composer cs:fix

# Run PHPStan (level 5)
composer stan

# Run PHPUnit tests
composer test
```

## Hooks & Filters

| Hook | Description |
|------|-------------|
| `wcaf_deferred_setup` | Fires on admin init after plugin activation |
| `wcaf_active_fixes` option | Stores array of applied fix keys |

## Free vs Pro Fixes

**Free:** Skip link, Focus indicator, Product alt text
**Pro (all fixes):** Keyboard trap, Form labels, Error messages, Color contrast, Heading hierarchy, Landmark roles

## License

GPL-2.0-or-later
