# Accessibility Auto-Fixer — Product Requirements Document

**Updated (April 11, 2026):** This plugin now covers BOTH WooCommerce AND Shopify. WooCommerce version is a WordPress plugin. Shopify version is a Shopify App. Same core accessibility fixer logic, different SDK integration layers.

## 1. Problem Statement & Opportunity

### The Problem
WooCommerce powers over 3.5 million active stores. Shopify powers millions more. The majority of these stores are operated by small businesses, agencies, and independent merchants across the EU, US, and globally. With web accessibility regulations such as **EN 301 549** (EU), **ADA Title III** (US), and **W3C WCAG 2.1 AA** becoming legally enforceable, store owners face:

- **High remediation costs** — Manual accessibility audits run $5,000–$50,000+ for mid-size stores
- **Technical complexity** — Most merchants lack in-house accessibility expertise
- **Ongoing maintenance burden** — Theme changes, plugin updates, and new content constantly reintroduce accessibility violations
- **False confidence** — Many rely on overlay widgets that claim compliance but don't actually fix underlying code issues

### The Opportunity
The accessibility compliance market is dominated by expensive, opaque overlay services. We see a differentiated opportunity:

1. **Transparent, automated code-level fixes** — not a JS overlay
2. **One-click remediation** for the most common violations per platform
3. **Pre-and-post compliance reporting** for liability documentation
4. **Freemium model** that lets merchants try before buying

### Dual-Platform Scope
This product ships on two platforms simultaneously:

| Platform | Distribution | Stack | Hosting |
|---|---|---|---|
| **WooCommerce** | WordPress.org + WooCommerce.com | PHP (WordPress plugin) | Customer's WordPress server |
| **Shopify** | Shopify App Store | Node.js/React (Shopify App SDK) | Shopify-hosted (no dedicated server needed) |

**Core fixer logic is shared** between both platforms — only the SDK integration layer differs.

---

## 2. Target Users

### Primary (WooCommerce)
- **EU-based WooCommerce store owners** (Germany, France, UK, Netherlands, Spain) — driven by EN 301 549 and EU Accessibility Act 2025
- **Accessibility-conscious developers and agencies** building/maintaining WooCommerce client sites

### Primary (Shopify)
- **EU-based Shopify store owners** — same regulatory drivers as WooCommerce
- **Shopify merchants who migrated from SendOwl** — already shopping for replacement apps
- **Accessibility-conscious Shopify developers and agencies**

### Secondary (Both Platforms)
- **US-based SMB owners** at risk of ADA lawsuits (demand letters are prolific)
- **Non-technical store owners** using premium themes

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
2. **Platform-specific, not generic** — Built by people who know WooCommerce hooks AND Shopify Liquid template patterns.
3. **Dual-platform** — One plugin/product covers both major e-commerce platforms.
4. **Transparent reporting** — You get a real WCAG citation breakdown, not a badge.
5. **Accessible pricing** — $49/yr vs $490+/yr for equivalent compliance documentation.
6. **Built for devs** — Hooks, filters, and a clean API for agency integrations (WooCommerce); App Bridge API for Shopify.

---

## 7. Technical Architecture

### WooCommerce Version (WordPress Plugin)

**Stack:**
- **PHP 7.4+** (required by WordPress/WooCommerce minimum)
- **WordPress 5.8+**, **WooCommerce 6.0+**
- **No external JS framework** — vanilla JS for frontend fixes (keeps it light)
- **CSS custom properties** for theme-safe overrides
- **Composer** for development dependencies only (PHPStan, Qafoo)
- No frontend build step (pure PHP + vanilla JS/CSS)

**Directory Structure:**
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
│   │   ├── Admin.php
│   │   ├── Dashboard.php
│   │   ├── Scan_Controller.php
│   │   └── Fix_Controller.php
│   ├── Frontend/
│   │   └── Frontend_Hooks.php
│   ├── Reports/
│   │   ├── Report_Generator.php
│   │   └── PDF_Builder.php
│   ├── API/
│   │   └── REST_Controller.php
│   └── Core/
│       ├── Plugin.php
│       ├── Config.php
│       └── Logger.php
└── templates/
    └── admin/
        ├── dashboard.php
        └── report.php
```

**Key Technical Decisions (WooCommerce):**
- **Scanner runs server-side** via WP Cron + transient caching
- **Fixes use WordPress hooks** (`the_content`, `wp_head`, output buffering on specific hooks)
- **CSS overrides via `wp_add_inline_style`** — safe, no `!important` spam
- **JS fixes via `wp_add_inline_script`** — scoped, no global conflicts
- **Database:** 2 custom tables — `wcaf_scan_results`, `wcaf_fix_log`
- **WP REST API** for agency bulk operations

### Shopify Version (Shopify App)

**Stack:**
- **Node.js 18+** with TypeScript
- **React 18** (Shopify Polaris components)
- **Shopify App SDK** (React embedded app, App Bridge)
- **Liquid template hooks** for storefront injection
- **External CDN** for static assets (Shopify hosts the app, no dedicated server needed)
- **Shopify Billing API** for subscription management

**Directory Structure:**
```
shopify-accessibility-fixer/
├── package.json
├── tsconfig.json
├── src/
│   ├── app/
│   │   ├── App.tsx                        # Root embedded app
│   │   ├── routes/
│   │   │   ├── index.tsx                  # Dashboard
│   │   │   ├── scan.tsx                   # Scan results page
│   │   │   └── settings.tsx               # Fix toggles
│   │   └── components/
│   │       ├── Dashboard.tsx
│   │       ├── ScanResults.tsx
│   │       └── FixToggle.tsx
│   ├── server/
│   │   ├── index.ts                       # Shopify App entry
│   │   ├── handlers/
│   │   │   ├── oauth.ts                   # Shopify OAuth
│   │   │   ├── webhook.ts                 # Store events
│   │   │   └── billing.ts                 # Subscription handling
│   │   └── middleware/
│   │       └── auth.ts                    # Session middleware
│   ├── fixer/
│   │   ├── CoreFixer.ts                   # Platform-agnostic fixer logic
│   │   ├── Skip_Link_Fixer.ts             # Reuse same logic as WooCommerce version
│   │   ├── Focus_Indicator_Fixer.ts
│   │   ├── Keyboard_Trap_Fixer.ts
│   │   ├── Alt_Text_Fixer.ts
│   │   ├── Form_Label_Fixer.ts
│   │   ├── Error_Message_Fixer.ts
│   │   ├── Color_Contrast_Fixer.ts
│   │   ├── Heading_Hierarchy_Fixer.ts
│   │   └── Landmark_Fixer.ts
│   └── lib/
│       ├── Scanner.ts                      # Page scanning logic
│       └── ThemeDetector.ts               # Detect Shopify theme for targeted fixes
└── web/
    └── assets/                             # Static assets on CDN
```

**Key Technical Decisions (Shopify):**
- **App hosted by Shopify** — no Heroku/VPS needed for the app itself
- **Liquid hooks** for storefront fixes (inject via `storefront-renderer` event hooks)
- **App Bridge** for admin UI (React embedded app)
- **App Proxy** for any publicly accessible pages (if needed)
- **External CDN** for JS/CSS assets only (Cloudflare R2 or similar)
- **Shopify Billing API** handles subscription billing — no separate payment processor needed
- **Core fixer classes** are TypeScript ports of the PHP fixer classes — same logic, same 10 fixes

### Shared Core

The `Fixer_Interface` and all 10 fixer classes are platform-agnostic. For the Shopify version, they are TypeScript ports of the PHP classes. Both platforms apply the same fixes to the same WCAG 2.1 AA criteria.

The key difference:
- **WooCommerce:** Fixers hook into PHP template rendering via WordPress hooks
- **Shopify:** Fixers hook into Liquid template rendering via Shopify App SDK event listeners

Both produce the same end result: real HTML/CSS fixes, not overlay widgets.

---

## 8. MVP Scope

### Must Have (MVP — 10 Auto-Fixes, Both Platforms)

**WooCommerce Version:**
- [ ] Page Scanner (runs on-demand, admin-triggered)
- [ ] All 10 fixer classes (implemented, toggleable per-issue)
- [ ] Admin dashboard with violation report
- [ ] Apply/Ignore per-issue
- [ ] Basic text report (in-browser)
- [ ] Freemium gating (3 fixes free / 10 pro)
- [ ] PDF report (Pro)
- [ ] WordPress.org submission

**Shopify Version:**
- [ ] Shopify OAuth + App Bridge setup
- [ ] All 10 fixer classes (TypeScript ports of PHP classes)
- [ ] Embedded app dashboard with violation report
- [ ] Apply/Ignore per-issue
- [ ] Basic text report
- [ ] Freemium gating (3 fixes free / 10 pro)
- [ ] PDF report (Pro)
- [ ] Shopify App Store submission

**Shared:**
- [ ] Same pricing tiers (Free / Pro $49/yr / Agency $149/yr)
- [ ] Same compliance report format
- [ ] Same 10 auto-fix WCAG criteria

### Should Have (Post-MVP)
- Automated scan on theme/plugin update (WP Cron hook / Shopify webhook)
- Color contrast fixer with live preview in admin
- White-label report (Agency plan)
- Multi-site support via API

### Won't Have (v1)
- WooCommerce.com listing at launch
- AI alt-text generation (placeholder only — requires external API)
- Full ADA/WCAG audit certification (requires human review)
- Shopify App Store at launch (WordPress.org first to establish track record)

---

## 9. Roadmap

### Phase 1 — WooCommerce MVP (Months 1–3)
- Core scanner + all 10 fixer classes (PHP)
- Admin dashboard + freemium gating
- WordPress.org plugin repository submission
- Basic text report
- WooCommerce.com marketplace submission (after WP.org confirms stability)

### Phase 2 — Shopify Version (Months 3–5)
- Shopify App SDK setup (Node.js/React)
- TypeScript ports of all 10 fixer classes
- Embedded app dashboard (App Bridge + Polaris)
- Shopify App Store submission
- Shopify Billing API integration for subscriptions

### Phase 3 — Reports + Polish (Month 4–6)
- PDF compliance report generation (both platforms)
- Scan result caching + performance improvements
- Email notification to admin when violations found post-update

### Phase 4 — Scale (Months 6+)
- AI-assisted alt-text generation (optional paid add-on)
- Chrome extension for live preview (WooCommerce)
- Accessibility score trend graphs over time
- White-label report (Agency plan)

**Note on parallel development:** Once the WooCommerce version is stable (Phase 1 complete), the Shopify version can be developed in parallel using the same fixer logic. The TypeScript port of the PHP fixer classes is the critical path item.

---

## 10. Distribution Plan

### Launch Sequence (Dual Platform)

**WooCommerce (Priority 1 — Month 1–3):**
1. **WordPress.org (Month 1)** — Free tier download, limited auto-fixes. Build initial reviews and bug reports. Establish SEO footprint.
2. **Product Hunt (Month 2)** — Launch Pro plan. Target developers and agencies.
3. **WooCommerce.com (Month 3)** — Submit to marketplace after WP.org reviews confirm stability.
4. **Twitter/X / LinkedIn (Month 1 onward)** — Content marketing: accessibility tips, compliance checklists, EU regulations explainers.

**Shopify (Priority 2 — Month 3–5):**
1. **Shopify App Store (Month 4–5)** — After WooCommerce version is stable. Leverage the same compliance messaging.
2. **SendOwl migration landing page** — "Accessibility compliance included" angle for merchants fleeing SendOwl.
3. **Cross-sell to existing WooCommerce customers** — Email list that has the accessibility fixer gets a Shopify version upsell.

### Key Messaging
- **Onesheets:** "Is Your Store ADA/EAA Ready?" (lead magnet for email capture)
- **Comparison page:** vs. accessiBe, AudioEye — focused on transparency and code-level fixes
- **Case studies:** 1 small EU merchant story (before/after compliance) per platform

### Compliance as a Feature
- Emphasize: "This generates the documentation your lawyer wants"
- Pro tier is framed as "compliance insurance," not a software subscription
- Both platforms use identical compliance report format — consistent documentation across a merchant's storefronts

---

## 11. Detailed User Personas

### Persona 1: Ana — EU WooCommerce Store Owner (Primary)

- **Profile:** Runs a mid-size artisan home goods store in the Netherlands. 300-600 orders/month. Self-manages WordPress + WooCommerce with occasional developer help.
- **Pain:** Received an email from a disability rights NGO referencing the EAA. Her developer said the fix would be $3,000-$5,000. She found accessiBe but read about the FTC fine and is scared of legal liability. She doesn't know what WCAG means.
- **Goal:** Understand what's broken, fix it automatically, get documentation she can send to her lawyer.
- **Tech level:** Low-moderate. Can install a plugin, click buttons in WordPress admin.
- **Willingness to pay:** $49/year if it genuinely generates the compliance report. Won't pay $490.

### Persona 2: Tom — WooCommerce Developer / Agency (Secondary)

- **Profile:** Runs a small WooCommerce agency in the UK. Manages 30+ client sites. Clients are asking about EAA compliance as part of their contracts with EU distributors.
- **Pain:** Needs a scalable way to audit and fix accessibility across all client sites. Manual accessibility audits don't scale. Existing tools are either expensive or overlay-based.
- **Goal:** Deploy via WordPress.org, run bulk scans via API, white-label the compliance report with his agency's logo.
- **Tech level:** Advanced. Understands WordPress hooks, WP REST API, PHP.
- **Willingness to pay:** $149/year Agency plan per client site; will negotiate volume.

### Persona 3: Ben — Non-Technical US Merchant (Tertiary)

- **Profile:** Owns a WooCommerce store selling outdoor equipment. Based in Texas. Got a demand letter from an ADA plaintiff firm (common shakedown tactic — $5K-$20K settlement requested).
- **Pain:** Never heard of WCAG. His lawyer said he needs "documentation of remediation efforts." Doesn't want to pay $10K to an agency.
- **Goal:** Install something, run a scan, auto-fix what's fixable, download a PDF report his lawyer can use.
- **Tech level:** Low. Comfortable with WordPress admin. Cannot write code.
- **Willingness to pay:** $49/year. One-time $9 scan if he's not sure.

---

## 12. Success Metrics / KPIs

### Acquisition

| Metric | Target (30 days) | Target (90 days) |
|---|---|---|
| WordPress.org active installs | 200 | 1,000 |
| Free-to-Pro conversion rate | 5% | 8-12% |
| WooCommerce.com reviews | 5 (4.5+ stars) | 20 (4.5+ stars) |

### Revenue

| Metric | Target |
|---|---|
| MRR at 90 days | $500 (100 Pro subscribers x $49/yr / 12) |
| MRR at 6 months | $2,500 |
| Agency plan subscribers at 6 months | 10 |

### Product

| Metric | Target |
|---|---|
| Scan completion rate | >95% |
| Fix application success rate | >90% |
| PDF report downloads (Pro) | >60% of Pro users in first 30 days |
| Support tickets / active installs | <3% per month |

### Retention

| Metric | Target |
|---|---|
| Annual renewal rate | >70% (compliance need is recurring — EAA requires ongoing monitoring) |
| Time-to-first-scan after install | <10 minutes |

---

## 13. Full Technical Reference

For complete technical architecture — including:
- Full directory structure
- Database schema (SQL)
- WP REST API endpoint definitions
- Authentication and authorization model
- WordPress hook map
- Security model
- Environment configuration
- Deployment and CI/CD

See: **`ARCHITECTURE.md`** in this directory.
