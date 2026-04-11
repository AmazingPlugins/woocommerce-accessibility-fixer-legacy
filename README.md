# WooCommerce Accessibility Auto-Fixer

One-click WCAG 2.1 AA compliance fixes for WooCommerce stores. Automatically fixes missing alt text, keyboard navigation, focus indicators, form labels, color contrast, and more.

## Requirements

- WordPress 5.8+
- WooCommerce 6.0+
- PHP 7.4+

## Installation

### Method 1: WordPress Admin (Recommended)

1. Download the latest `.zip` release from this repository
2. Go to **Plugins > Add New > Upload Plugin**
3. Upload the `.zip` file and click **Install Now**
4. Activate the plugin
5. Navigate to **WooCommerce > WCAG Auto-Fix** in your admin sidebar

### Method 2: FTP / File Manager

1. Upload the `woocommerce-accessibility-fixer` folder to `/wp-content/plugins/`
2. Log into WordPress and go to **Plugins**
3. Find the plugin and click **Activate**

### Method 3: WP-CLI

```bash
wp plugin install /path/to/woocommerce-accessibility-fixer.zip --activate
```

## Usage

1. After activation, go to **WooCommerce > WCAG Auto-Fix**
2. Click **Run Scan Now** to scan your store for accessibility violations
3. Review the results and click **Auto-Fix** next to any issue to apply the fix
4. Upgrade to Pro to unlock all 10 fixes and PDF compliance reports

## Auto-Fixes Available

### Free (3 fixes)
- **Skip-to-content link** — Injects a hidden skip link for keyboard users (WCAG 2.4.1)
- **Focus indicator** — Ensures keyboard focus is clearly visible (WCAG 2.4.7)
- **Missing product alt text** — Auto-fills empty alt attributes from product titles (WCAG 1.1.1)

### Pro (7 more)
- Keyboard navigation trap fixes
- Missing content image alt text
- Form label associations
- Error message associations
- Color contrast improvements
- Heading hierarchy correction
- ARIA landmark injection

## Upgrade to Pro

Pro features include all 10 auto-fixes, PDF compliance reports, ongoing scan monitoring, and priority support.

- **Pro Plan:** $49/year — up to 5 sites
- **Agency Plan:** $149/year — up to 25 sites + white-label reports

## Changelog

### 1.0.0
- Initial release
- 10 auto-fixes (3 free, 10 pro)
- Admin dashboard with scan + violation report
- Freemium pricing model

## Frequently Asked Questions

**Does this work with my theme?**
Yes. Auto-fixes are injected via WordPress hooks and work with any standards-compliant WooCommerce theme (Storefront, Flatsome, Astra, etc.).

**Will this slow down my site?**
No. The fixes are lightweight CSS/JS injections. The scanner runs only when triggered in the admin panel.

**Is this an overlay like accessiBe?**
No. We fix the underlying HTML/CSS code. No JavaScript overlay is used.

## License

GPL v2 or later.
