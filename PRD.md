# WooCommerce Accessibility Auto-Fixer — Product Requirements Document

## 1. Problem Statement & Opportunity

### The Problem
WooCommerce powers over 3.5 million active stores. The majority of these stores are operated by small businesses, agencies, and independent merchants across the EU, US, and globally. With web accessibility regulations such as **EN 301 549** (EU), **ADA Title III** (US), and **W3C WCAG 2.1 AA** becoming legally enforceable, store owners face:

- **High remediation costs** — Manual accessibility audits run $5,000–$50,000+ for mid-size stores
- **Technical complexity** — Most merchants lack in-house accessibility expertise
- **Ongoing maintenance burden** — Theme changes, plugin updates, and new content constantly reintroduce accessibility violations
- **False confidence** — Many rely on overlay widgets that claim compliance but don't actually fix underlying code issues

### The Opportunity
The accessibility compliance market is dominated by expensive, opaque overlay services. We see a differentiated opportunity:

1. **Transparent, automated code-level fixes** — not a JS overlay overlay
2. **One-click remediation** for the most common WooCommerce violations
3. **Pre-and-post compliance reporting** for liability documentation
4. **Freemium model** that lets merchants try before buying

---

## 2. Target Users

### Primary
- **EU-based WooCommerce store owners** (Germany, France, UK, Netherlands, Spain) — driven by EN 301 549 and EU Accessibility Act 2025
- **Accessibility-conscious developers and agencies** building/maintaining WooCommerce client sites

### Secondary
- **US-based SMB owners** at risk of ADA lawsuits (demand letters are prolific)
- **Non-technical store owners** using premium themes (Storefront, Flatsome, Astra)

### User Pain Priorities
1. "I got a demand letter / my agency flagged accessibility issues"
2. "I don't know what to fix or how to fix it"
3. "I can't afford a $20k audit"
4. "I need documentation in case I get sued"

---

## 3. The 10 MVP Auto-Fixes

These fixes address the most common WCAG 2.1 AA violations found on WooCommerce sites, identified from industry audit data (WebAIM, the A11Y Project, WooCommerce core issue tracker):

### Navigation & Keyboard
1. **Missing skip-to-content link** — Inject a visually hidden skip link as the first focusable element
2. **Focus indicator enhancement** — Replace browser-default 2px outline with high-contrast 3px solid outline in brand color (configurable)
3. **Keyboard navigation traps** — Remove `tabindex="-1"` abuse; fix modal/drawer focus trapping so Escape closes and Tab cycles correctly

### Images & Media
4. **Missing alt text on product images** — Auto-generate alt from product title if empty; flag products with missing alt in admin
5. **Missing alt text on content images** — Same logic for post thumbnails and widget images

### Forms & Controls
6. **Form label association** — Auto-wrap bare `placeholder` inputs with associated `<label>`; inject `aria-label` or `aria-labelledby` where semantic markup is absent
7. **Error message association** — Ensure form validation errors use `aria-describedby` to associate the error text with the input field

### Color & Contrast
8. **Insufficient color contrast** — Identify text/background pairs below 4.5:1 ratio; offer one-click "darken text" or "lighten background" adjustments via CSS variable overrides

### Structure & Semantics
9. **Missing heading hierarchy** — Detect `<h1>` duplicates, `<h4>`–`<h6>` without prior `<h3>`, and missing `<h1>` on product pages; auto-insert corrected heading markup
10. **Missing ARIA landmarks** — Inject `<header role="banner">`, `<nav role="navigation">`, `<main role="main">`, `<footer role="contentinfo">` where WooCommerce theme templates omit them

---

## 4. User Flow

```
[Install & Activate]
       ↓
[Plugin Admin Panel — Dashboard]
       ↓
[Run Free Scan] → discovers violations across all pages
       ↓
[Violation Report] → list of issues with severity + WCAG criterion
       ↓
[Auto-Fix Toggle] → user selects which fixes to apply
       ↓
[Apply Fixes] → changes applied; site retested
       ↓
[Compliance Report Generated] → PDF export for documentation
       ↓
[Upgrade Prompt] → free tier: 3 fixes; Pro unlocks all 10
```

### Admin UX
- Dashboard card: "X issues found, Y auto-fixable"
- Per-issue toggle: "Apply this fix" / "Ignore"
- "Apply All Fixes" button
- Compliance report download (.pdf or .html)

---

## 5. Freemium Model

### Free Tier
- Unlimited scans
- Auto-fix **3 issues** (skip link, focus indicators, alt text on product images)
- Basic violation report (text, no PDF export)
- 1 site license

### Pro Plan — $49/year
- All 10 auto-fixes
- PDF compliance report with WCAG criterion citations
- Ongoing monitoring (scan on theme/plugin update)
- Priority support
- Up to 5 sites

### Agency Plan — $149/year
- Pro features
- Up to 25 sites
- White-label report option
- API access for bulk scanning

### Pay-as-You-Go (Launch Tier)
- $9 one-time scan + report for a single domain
- No auto-fix; purely diagnostic

---

## 6. Competitive Landscape

| Competitor | Approach | Price | Key Weakness |
|---|---|---|---|
| **accessiBe** | JS overlay, claims "AI-powered" full compliance | $490–$1,490/yr | Does not fix underlying code; many lawsuits dismissed against their customers; sued by ADA plaintiff attorneys |
| **AudioEye** | JS overlay + some code fixes | $500–$2,500/yr | Expensive; still overlay-heavy; limited WooCommerce-specific logic |
| **UserWay** | Free JS widget + paid tier | Free / $99–$490/yr | Same overlay problem; many accessibility professionals criticize it |
| **Audio Accessibility (WooCommerce plugin)** | Basic alt-text helper only | Free | Limited scope; no auto-fix, no reporting |
| **User1st** | Overlay + manual audit hybrid | €499+/yr | EU-focused; expensive; not WooCommerce-specific |
| **ours** | Code-level auto-fixes, transparent, WooCommerce-native | $49/yr | Early stage; brand new |

### Why We're Different
1. **We fix the code, not mask it** — No overlay. Our fixes modify the actual rendered HTML/CSS.
2. **WooCommerce-specific, not generic** — Built by people who know WooCommerce hooks, template hierarchy, and common theme patterns.
3. **Transparent reporting** — You get a real WCAG citation breakdown, not a badge.
4. **Accessible pricing** — $49/yr vs $490+/yr for equivalent compliance documentation.
5. **Built for devs** — Hooks, filters, and a clean API for agency integrations.

---

## 7. Technical Architecture

### Stack
- **PHP 7.4+** (required by WordPress/WooCommerce minimum)
- **WordPress 5.8+**, **WooCommerce 6.0+**
- **No external JS framework** — vanilla JS for frontend fixes (keeps it light)
- **CSS custom properties** for theme-safe overrides
- **Composer** for development dependencies only (PHPStan, Qafoo)
- No frontend build step (pure PHP + vanilla JS/CSS)

### Directory Structure
```
woocommerce-accessibility-fixer/
├── woocommerce-accessibility-fixer.php      # Main plugin file
├── composer.json
├── README.md
├── .gitignore
├── assets/
│   ├── css/
│   │   └── admin.css
│   ├── js/
│   │   ├── admin.js
│   │   └── frontend.js
│   └── images/
├── src/
│   ├── Scanner/
│   │   ├── Scanner_Interface.php
│   │   ├── Page_Scanner.php               # Scans individual pages
│   │   └── Store_Scanner.php               # Orchestrates full store scan
│   ├── Fixers/
│   │   ├── Fixer_Interface.php
│   │   ├── Skip_Link_Fixer.php
│   │   ├── Focus_Indicator_Fixer.php
│   │   ├── Keyboard_Trap_Fixer.php
│   │   ├── Alt_Text_Fixer.php
│   │   ├── Form_Label_Fixer.php
│   │   ├── Error_Message_Fixer.php
│   │   ├── Color_Contrast_Fixer.php
│   │   ├── Heading_Hierarchy_Fixer.php
│   │   └── Landmark_Fixer.php
│   ├── Admin/
│   │   ├── Admin.php                       # Admin menu/pages setup
│   │   ├── Dashboard.php                   # Main dashboard view
│   │   ├── Scan_Controller.php              # Handles scan AJAX requests
│   │   └── Fix_Controller.php              # Handles apply-fix AJAX requests
│   ├── Frontend/
│   │   └── Frontend_Hooks.php              # Registers frontend fix hooks
│   ├── Reports/
│   │   ├── Report_Generator.php
│   │   └── PDF_Builder.php                  # Generates downloadable compliance report
│   ├── API/
│   │   └── REST_Controller.php             # REST API endpoints for agency integrations
│   └── Core/
│       ├── Plugin.php                      # Main plugin class (init, activation, deactivation)
│       ├── Config.php                      # Plugin configuration
│       └── Logger.php                      # Audit logging
└── templates/
    └── admin/
        ├── dashboard.php
        └── report.php
```

### Key Technical Decisions
- **Scanner runs server-side** via WP Cron + transient caching — no external API calls during scan
- **Fixes use WordPress hooks** (`the_content`, `wp_head`, output buffering on specific hooks) — won't break themes that override templates
- **CSS overrides via `wp_add_inline_style`** — safe, no `!important` spam
- **JS fixes via `wp_add_inline_script`** — scoped, no global conflicts
- **Database:** 2 custom tables — `wcaf_scan_results`, `wcaf_fix_log` (audit trail for legal protection)
- **WP REST API** for agency bulk operations

---

## 8. MVP Scope

### Must Have (MVP — 10 Auto-Fixes)
- [x] Page Scanner (runs on-demand, admin-triggered)
- [x] All 10 fixer classes (implemented, toggleable per-issue)
- [x] Admin dashboard with violation report
- [x] Apply/Ignore per-issue
- [x] Basic text report (in-browser)
- [x] Freemium gating (3 fixes free / 10 pro)
- [x] PDF report (Pro)

### Should Have (Post-MVP)
- Automated scan on theme/plugin update (WP Cron hook)
- Color contrast fixer with live preview in admin
- White-label report (Agency plan)
- Multi-site support via WP REST API

### Won't Have (v1)
- WooCommerce.com listing at launch
- AI alt-text generation (placeholder only — requires external API)
- Full ADA/WCAG audit certification (requires human review)

---

## 9. Roadmap

### Phase 1 — MVP (Months 1–2)
- Core scanner + all 10 fixer classes
- Admin dashboard + freemium gating
- WordPress.org plugin repository submission
- Basic text report

### Phase 2 — Reports + Polish (Month 3)
- PDF compliance report generation
- Scan result caching + performance improvements
- Email notification to admin when violations found post-update

### Phase 3 — WooCommerce.com + Agency (Months 4–5)
- WooCommerce.com marketplace listing
- Agency plan (white-label reports, API)
- Multisite support

### Phase 4 — Scale (Months 6+)
- AI-assisted alt-text generation (optional paid add-on)
- Chrome extension for live preview
- Accessibility score trend graphs over time

---

## 10. Distribution Plan

### Launch Sequence
1. **WordPress.org (Month 1)** — Free tier download, limited auto-fixes. Build initial reviews and bug reports. Establish SEO footprint.
2. **Product Hunt (Month 2)** — Launch Pro plan. Target developers and agencies.
3. **WooCommerce.com (Month 3)** — Submit to marketplace after WP.org reviews confirm stability.
4. **Twitter/X / LinkedIn (Month 1 onward)** — Content marketing: accessibility tips, compliance checklists, EU regulations explainers.

### Key Messaging
- **Onesheets:** "Is Your WooCommerce Store ADA-Ready?" (lead magnet for email capture)
- **Comparison page:** vs. accessiBe, AudioEye — focused on transparency and code-level fixes
- **Case studies:** 1 small EU merchant story (before/after compliance)

### Compliance as a Feature
- Emphasize: "This generates the documentation your lawyer wants"
- Pro tier is framed as "compliance insurance," not a software subscription
