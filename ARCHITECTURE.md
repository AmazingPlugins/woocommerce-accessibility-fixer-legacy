# WooCommerce Accessibility Auto-Fixer — Technical Architecture

**Plugin:** WooCommerce Accessibility Auto-Fixer
**Repo:** AmazingPlugins/woocommerce-accessibility-fixer
**Stack:** PHP 7.4+ / WordPress plugin
**Date:** April 11, 2026

---

## 1. Directory Structure

```
woocommerce-accessibility-fixer/
├── woocommerce-accessibility-fixer.php      # Plugin bootstrap + header
├── composer.json                            # Dev dependencies (PHPStan, WP-Browser)
├── phpcs.xml                                # PHP_CodeSniffer config (WordPress standard)
├── README.md
├── README.txt                               # WordPress.org format
├── .gitignore
│
├── assets/
│   ├── css/
│   │   ├── admin.css                        # Admin dashboard styles
│   │   └── admin.min.css
│   ├── js/
│   │   ├── admin.js                         # Admin dashboard interactions
│   │   ├── admin.min.js
│   │   ├── frontend.js                      # Frontend fix injections (skip link, focus, etc.)
│   │   └── frontend.min.js
│   └── images/
│       └── icon-128x128.png                 # WordPress.org plugin icon
│
├── src/
│   ├── Core/
│   │   ├── Plugin.php                       # Main plugin class, registers all hooks
│   │   ├── Config.php                       # Centralized config (version, DB version, option keys)
│   │   ├── Activator.php                    # Install/activate: create DB tables, set defaults
│   │   ├── Deactivator.php                  # Deactivate: flush cache, unschedule crons
│   │   ├── Uninstaller.php                  # Full cleanup: drop tables, delete options
│   │   └── Logger.php                       # Wraps WP_Error + error_log; debug-mode aware
│   │
│   ├── Scanner/
│   │   ├── Scanner_Interface.php            # contract: scan(url): Scan_Result
│   │   ├── Page_Scanner.php                 # Fetches page HTML via wp_remote_get, runs all detectors
│   │   ├── Store_Scanner.php                # Iterates all WC pages (shop, product, cart, checkout, account)
│   │   └── Detectors/
│   │       ├── Detector_Interface.php       # contract: detect(DOMDocument): Violation[]
│   │       ├── Skip_Link_Detector.php
│   │       ├── Focus_Indicator_Detector.php
│   │       ├── Keyboard_Trap_Detector.php
│   │       ├── Alt_Text_Detector.php
│   │       ├── Form_Label_Detector.php
│   │       ├── Error_Message_Detector.php
│   │       ├── Color_Contrast_Detector.php
│   │       ├── Heading_Hierarchy_Detector.php
│   │       └── Landmark_Detector.php
│   │
│   ├── Fixers/
│   │   ├── Fixer_Interface.php              # contract: apply(): bool, revert(): bool, is_active(): bool
│   │   ├── Abstract_Fixer.php               # Shared: option storage, hook registration pattern
│   │   ├── Skip_Link_Fixer.php              # Hook: wp_body_open (inject skip link HTML)
│   │   ├── Focus_Indicator_Fixer.php        # Hook: wp_head (inject CSS outline rules)
│   │   ├── Keyboard_Trap_Fixer.php          # Hook: wp_footer (inject JS focus trap fix)
│   │   ├── Alt_Text_Fixer.php               # Hook: woocommerce_product_get_image (inject alt)
│   │   ├── Form_Label_Fixer.php             # Hook: woocommerce_checkout_fields (wrap labels)
│   │   ├── Error_Message_Fixer.php          # Hook: woocommerce_add_error (aria-describedby)
│   │   ├── Color_Contrast_Fixer.php         # Hook: wp_head (inject corrective CSS vars)
│   │   ├── Heading_Hierarchy_Fixer.php      # Hook: the_content (DOMDocument rewrite)
│   │   └── Landmark_Fixer.php               # Hook: wp_footer (inject JS ARIA role patch)
│   │
│   ├── Admin/
│   │   ├── Admin.php                        # Register admin menu, enqueue admin assets
│   │   ├── Dashboard.php                    # Dashboard page controller + render
│   │   ├── Scan_Controller.php              # AJAX: trigger scan, poll status
│   │   └── Fix_Controller.php               # AJAX: apply fix, revert fix, bulk apply
│   │
│   ├── Frontend/
│   │   └── Frontend_Hooks.php               # Conditionally load active fixer hooks on frontend
│   │
│   ├── Reports/
│   │   ├── Report_Generator.php             # Compiles scan results into report data structure
│   │   └── PDF_Builder.php                  # Generates PDF using TCPDF (bundled, Pro only)
│   │
│   ├── API/
│   │   └── REST_Controller.php              # WP REST API: /wcaf/v1/ namespace (Agency plan)
│   │
│   └── License/
│       ├── License_Manager.php              # EDD Software Licensing client (or custom)
│       └── Upgrade_Prompt.php               # Renders freemium upgrade prompts
│
└── templates/
    └── admin/
        ├── dashboard.php                    # Dashboard HTML template
        ├── scan-results.php                 # Scan results table template
        └── report.php                       # Printable compliance report template
```

---

## 2. Database Schema

### Table: `{prefix}wcaf_scan_results`

Stores per-page scan results. One row per violation instance.

```sql
CREATE TABLE {prefix}wcaf_scan_results (
    id              BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    scan_id         VARCHAR(36)         NOT NULL,           -- UUID for the scan run
    page_url        VARCHAR(2048)       NOT NULL,
    page_type       VARCHAR(64)         NOT NULL,           -- 'shop', 'product', 'cart', 'checkout', 'account', 'other'
    violation_key   VARCHAR(64)         NOT NULL,           -- e.g. 'skip_link', 'alt_text', 'form_label'
    wcag_criterion  VARCHAR(16)         NOT NULL,           -- e.g. '1.1.1', '2.4.1', '4.1.2'
    severity        ENUM('critical','serious','moderate','minor') NOT NULL DEFAULT 'serious',
    element_html    TEXT                    NULL,           -- Offending HTML snippet (truncated to 500 chars)
    auto_fixable    TINYINT(1)          NOT NULL DEFAULT 1,
    fix_status      ENUM('unfixed','fixed','ignored','reverted') NOT NULL DEFAULT 'unfixed',
    fixed_at        DATETIME                NULL,
    created_at      DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_scan_id (scan_id),
    KEY idx_page_type (page_type),
    KEY idx_violation_key (violation_key),
    KEY idx_fix_status (fix_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Table: `{prefix}wcaf_fix_log`

Audit log of every fix applied or reverted.

```sql
CREATE TABLE {prefix}wcaf_fix_log (
    id              BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    scan_result_id  BIGINT(20) UNSIGNED NOT NULL,
    fixer_class     VARCHAR(128)        NOT NULL,           -- e.g. 'Skip_Link_Fixer'
    action          ENUM('apply','revert','ignore') NOT NULL,
    performed_by    BIGINT(20) UNSIGNED NOT NULL,           -- wp_users.ID
    config_snapshot TEXT                    NULL,           -- JSON: fixer settings at time of apply
    notes           TEXT                    NULL,
    created_at      DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_scan_result_id (scan_result_id),
    KEY idx_fixer_class (fixer_class),
    KEY idx_action (action)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### WordPress Options Used

| Option Key | Type | Description |
|---|---|---|
| `wcaf_version` | string | Installed plugin version |
| `wcaf_db_version` | int | DB schema version (for migrations) |
| `wcaf_active_fixers` | array (JSON) | List of enabled fixer keys |
| `wcaf_license_key` | string | Pro/Agency license key |
| `wcaf_license_status` | string | 'valid', 'invalid', 'expired' |
| `wcaf_last_scan_id` | string | UUID of last completed scan |
| `wcaf_last_scan_at` | datetime | Timestamp of last scan |
| `wcaf_scan_schedule` | string | Cron schedule: 'manual', 'daily', 'weekly' |
| `wcaf_fixer_config_{key}` | JSON | Per-fixer configuration values |
| `wcaf_report_branding` | JSON | Agency: custom logo, org name for PDF |

---

## 3. API Endpoints (WP REST API)

**Namespace:** `/wp-json/wcaf/v1/`
**Authentication:** WordPress nonce (admin) or Application Password (Agency API)
**Authorization:** `manage_woocommerce` capability required for all endpoints

### Scan Endpoints

| Method | Path | Description | Plan |
|---|---|---|---|
| `POST` | `/scans` | Trigger a new full store scan | Free+ |
| `GET` | `/scans/{scan_id}` | Get scan status + results | Free+ |
| `GET` | `/scans` | List all scan runs (paginated) | Pro+ |
| `DELETE` | `/scans/{scan_id}` | Delete scan and its results | Pro+ |

**POST /scans — Request:**
```json
{
  "scope": "full" | "checkout" | "product" | "shop",
  "urls": ["https://..."]  // optional: specific URLs to scan
}
```

**POST /scans — Response:**
```json
{
  "scan_id": "uuid",
  "status": "queued",
  "estimated_pages": 12,
  "queued_at": "2026-04-11T10:00:00Z"
}
```

**GET /scans/{scan_id} — Response:**
```json
{
  "scan_id": "uuid",
  "status": "complete",
  "pages_scanned": 12,
  "total_violations": 47,
  "violations_by_type": {
    "alt_text": 15,
    "form_label": 8,
    "skip_link": 1
  },
  "results": [
    {
      "id": 123,
      "page_url": "https://store.com/checkout",
      "page_type": "checkout",
      "violation_key": "form_label",
      "wcag_criterion": "1.3.1",
      "severity": "critical",
      "element_html": "<input type=\"text\" placeholder=\"First name\">",
      "auto_fixable": true,
      "fix_status": "unfixed"
    }
  ]
}
```

### Fix Endpoints

| Method | Path | Description | Plan |
|---|---|---|---|
| `POST` | `/fixes` | Apply one or more fixes | Free (limited) / Pro |
| `GET` | `/fixes` | List all applied fixes | Pro+ |
| `DELETE` | `/fixes/{fix_id}` | Revert a fix | Pro+ |
| `POST` | `/fixes/bulk` | Apply all auto-fixable violations | Agency |

**POST /fixes — Request:**
```json
{
  "scan_result_ids": [123, 124, 125],
  "action": "apply" | "ignore" | "revert"
}
```

**POST /fixes — Response:**
```json
{
  "applied": 3,
  "failed": 0,
  "log_ids": [456, 457, 458]
}
```

### Report Endpoints

| Method | Path | Description | Plan |
|---|---|---|---|
| `GET` | `/reports/{scan_id}` | Get report data (JSON) | Free (basic) / Pro (full) |
| `GET` | `/reports/{scan_id}/pdf` | Download PDF compliance report | Pro+ |

---

## 4. Authentication and Authorization Model

### Admin UI

- All admin AJAX calls use `wp_nonce` with action `wcaf_admin_nonce`
- Capability check: `current_user_can('manage_woocommerce')` on every admin action
- Nonce verified on every AJAX handler before processing

### REST API (Agency Plan)

- Application Passwords (WordPress 5.6+) for programmatic access
- Bearer token in `Authorization: Basic base64(user:app_password)` header
- Rate limiting: 100 requests/minute per application password (enforced via transients)
- All destructive operations (DELETE, bulk apply) additionally require `wcaf_api_write` meta capability

### License Verification

- Pro/Agency: license key validated against `api.amazingplugins.com/v1/license/verify`
- Validation cached in `wcaf_license_status` option (re-checks weekly)
- Graceful degradation: if license check API is unreachable, cached status is used for up to 30 days
- License is tied to domain (site_url), not user account

---

## 5. WordPress Hook Architecture

### Scan Hooks (admin/server-side)

```
wp_ajax_wcaf_trigger_scan  → Scan_Controller::ajax_trigger_scan()
wp_ajax_wcaf_poll_scan     → Scan_Controller::ajax_poll_scan()
wp_cron (wcaf_daily_scan)  → Store_Scanner::run_scheduled_scan()
```

### Fix Hooks (frontend, conditional on active fixers)

| Hook | Fixer | Notes |
|---|---|---|
| `wp_body_open` | Skip_Link_Fixer | First DOM element after `<body>` |
| `wp_head` (priority 5) | Focus_Indicator_Fixer | CSS injected early to avoid override |
| `wp_head` (priority 5) | Color_Contrast_Fixer | CSS custom property overrides |
| `wp_footer` | Keyboard_Trap_Fixer | JS runs after all modals/drawers loaded |
| `wp_footer` | Landmark_Fixer | JS patches ARIA roles post-render |
| `woocommerce_product_get_image` | Alt_Text_Fixer | Filter on product image HTML |
| `woocommerce_checkout_fields` | Form_Label_Fixer | Filter on checkout field definitions |
| `woocommerce_add_error` | Error_Message_Fixer | Filter on error message HTML |
| `the_content` | Heading_Hierarchy_Fixer | Filter on post/page content HTML |

### Admin Hooks

```
admin_menu          → Admin::register_menu()
admin_enqueue_scripts → Admin::enqueue_assets()
wp_ajax_wcaf_*      → Fix_Controller / Scan_Controller handlers
rest_api_init       → REST_Controller::register_routes()
```

---

## 6. Security Model

### Input Validation

- All AJAX input sanitized with `sanitize_text_field()` / `absint()` before processing
- Scan URLs validated: must be same-domain (`get_site_url()` prefix check)
- Fix scope validated against whitelist of known fixer keys
- REST API: JSON input validated against schemas in `register_rest_route()` args

### Output Escaping

- All template output uses `esc_html()`, `esc_attr()`, `esc_url()`, `wp_kses()`
- CSS injected via `wp_add_inline_style()` — value escaping applied
- JS injected via `wp_add_inline_script()` — JSON-encoded data via `wp_json_encode()`
- PDF content: all merchant data passed through `htmlspecialchars()` before TCPDF rendering

### Database Security

- All DB queries use `$wpdb->prepare()` with type-safe placeholders
- No raw string interpolation in SQL
- Custom tables use WordPress table prefix

### SSRF Protection (Scanner)

The scanner fetches pages via `wp_remote_get()`. Mitigation:
- Only site-own URLs allowed (prefix-checked against `get_site_url()`)
- `WP_Http::request()` timeout set to 10 seconds
- DNS rebinding: WordPress' built-in `http_request_host_is_external` filter restricts to site domain

### Third-Party Code

- TCPDF (PDF generation, Pro) bundled in `vendor/` — no remote loading
- No external JS files loaded from CDN on frontend (all assets local)
- No external analytics or telemetry without explicit user consent

---

## 7. Third-Party Integrations

| Service | Purpose | Auth Method | Plan |
|---|---|---|---|
| `api.amazingplugins.com` | License validation | HMAC-signed HTTP request | Pro/Agency |
| WordPress.org update API | Plugin updates | Standard WP update check | All |
| TCPDF | PDF report generation | Bundled library | Pro/Agency |

---

## 8. Environment Variables

No `.env` file needed — WordPress plugin. All configuration via `wp-config.php` constants or admin options UI.

Optionally definable in `wp-config.php`:

| Constant | Default | Description |
|---|---|---|
| `WCAF_DEBUG` | `false` | Enable verbose logging to `WP_DEBUG_LOG` |
| `WCAF_SCAN_TIMEOUT` | `10` | HTTP timeout for scanner (seconds) |
| `WCAF_MAX_PAGES` | `50` | Max pages per scan run |
| `WCAF_LICENSE_API_URL` | `https://api.amazingplugins.com/v1` | License server URL (override for staging) |

---

## 9. Deployment Model

### Distribution

1. **WordPress.org plugin repository** — `.zip` generated by GitHub Actions; submitted via SVN
2. **Direct download** on `amazingplugins.com` — same `.zip` with Pro features unlocked via license key
3. **WooCommerce.com marketplace** — separate listing (Phase 2)

### Build Pipeline

```
GitHub Actions → on tag push (v*):
  1. composer install --no-dev
  2. php vendor/bin/phpcs --standard=WordPress src/        # Lint check
  3. php vendor/bin/phpstan analyse src/                   # Static analysis
  4. Build assets (minify CSS/JS)
  5. Create plugin .zip (exclude: tests/, .github/, dev config)
  6. Upload to GitHub Release
  7. SVN commit to WordPress.org (automated via wp-plugin-deploy action)
```

### Versioning

- Semantic versioning: `MAJOR.MINOR.PATCH`
- DB version tracked separately in `wcaf_db_version` option
- On upgrade: `Activator::maybe_upgrade()` compares DB version and runs migrations

---

## 10. Performance Considerations

- **Scanner runs async**: triggered via AJAX, status polled. Never blocks page load.
- **Scan results cached**: stored in DB, not re-scanned on every page load
- **Frontend fix scripts**: loaded only when active fixers require them (`wp_script_is` checks)
- **CSS fixes are minimal**: inline styles scoped to `body.wcaf-active` class to avoid conflicts
- **WP Cron**: scheduled scans run at off-peak times (configurable; default: 3 AM)
- **Transients**: scan status and license check cached via `set_transient()`
