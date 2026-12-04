# Roadmap

Tick items (`[x]`) as they are completed and log each session in `PROGRESS.md`.

## Phase 0 — Planning & docs
- [x] Analyse requirements (12 features) and choose approach → `ARCHITECTURE.md`
- [x] Project docs: AGENTS.md, CLAUDE.md, FEATURES.md, ROADMAP.md, PROGRESS.md, TESTING.md

## Phase 1 — Core (MVP foundations)
- [x] Plugin bootstrap, constants, activation/deactivation, uninstall
- [x] Install: DB tables `sccm_cookies`, `sccm_consent_log`; default options; upgrade routine
- [x] Settings class with defaults, sanitising, import/export JSON
- [x] Categories class (4 fixed keys, labels, Consent Mode mapping)
- [x] Cookie registry (CRUD, wildcard matching, pending items, version bump on change)
- [x] Service library (GA4, GTM, Google Ads, Meta Pixel, LinkedIn, TikTok, Hotjar, Clarity,
      HubSpot, YouTube, Vimeo, Google Maps, Google Fonts, reCAPTCHA, WordPress core, WooCommerce)

## Phase 2 — Visitor side (features 1–6, 10–12)
- [x] Head boot script: Consent Mode default + returning-visitor update + config JSON
- [x] Banner (3 layouts: bar, box, modal), equal buttons, accessible
- [x] Preferences modal with toggles, cookie lists, consent ID, GPC notice
- [x] Release engine (scripts sequential, iframes, links), placeholder for iframes
- [x] Cookie/localStorage cleanup for denied categories; reload on withdrawal
- [x] Re-ask logic (version, expiry, reject grace period)
- [x] Floating settings button, `#sccm-preferences` links, `[sccm_cookie_settings]`
- [x] GPC detection + scope setting
- [x] Optimiser-exclusion attributes on own scripts

## Phase 3 — Server side (features 7–9)
- [x] Output-buffer blocker for script/iframe/link tags (rules from settings + services)
- [x] Optional GTM / GA4 loader by ID
- [x] REST `/sccm/v1/consent` → consent log (validation, rate limit, IP anonymise/hash)
- [x] REST `/sccm/v1/report` → pending cookies (validation, rate limit)
- [x] Server scanner (cron + manual) + service detection
- [x] Daily change email for new items (at a chosen time, only when something changed)
- [x] Log retention purge (daily cron)

## Phase 4 — Admin
- [x] Menu + tabs: General, Appearance, Texts, Categories, Cookies, Blocking, Scanner, Consent Log, Tools
      (v0.1.0; **simplified in Phase 5b to Dashboard, Cookies, Banner, Settings, Consent Records, Tools**)
- [x] Cookies tab: list, add/edit/delete, approve pending, add from library
- [x] Consent Log tab: list, search, date filter, CSV export, purge
- [x] Tools tab: export/import settings JSON, "Ask everyone again", create Cookie Policy page
- [x] `[sccm_cookie_policy]` shortcode

## Phase 5 — Quality
- [x] Automated checks: `php -l`, `node --check`, PHP unit tests (`npm test`)
- [x] Local WordPress end-to-end run of TESTING.md (all 12 features)
- [x] readme.txt, CHANGELOG
- [x] `.pot` translation template (`languages/smart-cookie-consent-manager.pot`; regenerate with `wp i18n make-pot . languages/smart-cookie-consent-manager.pot --exclude=node_modules,tests,docs,.github`)
- [ ] Staging test on a real site with the TESTING.md checklist (incl. Compliance review)
- [ ] Release 1.2.0 (merge to `main`, tag + zip) after the staging test

## Phase 5b — Pre-staging changes requested after v0.1.0 (2026-10-05)
- [x] Simpler admin: Dashboard (status, to-do, key numbers), 6 tabs, Help panel
- [x] Cookiebot-style category names; category switches in the banner; consent status/ID/date
- [x] Quiet scanner: short accurate cookie list, Needs review inbox, upgrade clean-up
- [x] Optional consent expiry (presets, custom days, session); five widget positions incl. edge tabs
- [x] Round 2 (owner feedback): cache-busted assets, Cookiebot-style tabbed dialog (Consent /
      Details / About), button order, "Cookies" edge tabs, browser scan + third-party cookie library
- [x] Round 3 (owner feedback): compact banner style (default) + Customize, hashed asset files
      (cache-proof on NitroPack/CDNs), NitroPack/GTranslate/chat/pixel services, menu pages
      in the scan, scan diagnostics, Help button alignment
- [x] HTML alert email, several recipients, sample email
- [x] Round 4 (owner feedback, session 6): Cookie Policy page follows the theme + no sidebar +
      cache refresh after scans, four button orders, theme-proof banner (#sccm-app scope, no
      wrapping buttons), first-visit preview, no "Show details" link, dark-mode-safe email,
      automatic page-cache clearing, other-CMP warning, AMP/page-builder exclusions, .pot
- [x] Performance review (see `PERFORMANCE.md`)
- [x] Round 12 (owner feedback): adjustable "learn from visitors" thresholds, shortened IPs shown
      as `***`, optional full IP, search records by IP address
- [x] Compliance review point 6: real cookie durations from scans, consent cookie duration,
      "No expiry date" for local storage
- [ ] Review against the live Cookiebot banner and account (not reachable from the build environment)
- [x] Hotfix 1.2.1 (production, 2026-10-27): "Scan now" works on hosts with an object cache
      (WP Engine, Redis, Memcached); page-cache-only clears; readable scan errors
- [x] 1.2.2 (production, 2026-10-27): "Scan now" ignores cookies that were only in the admin's
      browser (proof rule, real visitors decide); Intercom device cookie in the library
- [x] 1.2.3 (2026-10-27): Google Maps is Marketing (NID is used for ads); DB v6 moves existing rows
- [x] 1.3.0 (2026-10-28): Compliance menu + submenu, Help tab, Dashboard with charts, banner
      version in Records / About tab / Tools / CSV, clearer third-party-file email, speed hints
      ignored, security hardening and code-quality pass
- [x] 1.3.1 (2026-10-28): full-width admin, Dashboard without the hero box (banner card),
      attention only when needed, existing Cookie Policy page linked again (no duplicates)
- [x] 1.3.2 (2026-10-28): cookie list columns aligned across categories; phone layout
- [x] 1.3.3 (2026-10-28): banner kept on cached pages after an update (old asset copies kept
      30 days, page caches cleared when assets change)
- [x] 1.3.4 (2026-11-03): records and reports go straight to admin-ajax.php when the REST API
      is blocked for visitors (no 401 first); setting "How records are sent"
- [x] 1.3.5 (2026-11-10): admin-area cookies no longer listed (browsers of WordPress users never
      report; "Scan now" as a visitor); one email per recipient, website address, how found
- [x] 1.3.6 (2026-11-10): everything the plugin keeps in the browser is in the sccm_consent cookie
- [x] 1.4.0 (2026-11-12): weekly consent report email for stakeholders (charts), "Send report now"
- [x] 1.4.1 (2026-11-12): report sent in the background (no page held by a slow mail service); classes load by name
- [x] 1.4.2 (2026-11-13): weekly report readability (Outlook font, green/red arrows, aligned tiles, the rest explained)
- [x] 1.4.3 (2026-11-13): legend colours in Outlook (■ characters)
- [x] 1.4.4 (2026-11-16): the page a visitor-reported cookie was seen on (email + Cookies tab)
- [x] 1.5.1 (2026-11-25): a service whose WordPress plugin is active counts as loaded (GTranslate)
- [x] 1.5.2 (2026-12-04): export / import consent records in Tools (duplicates skipped, privacy settings applied, imported marked)
- [x] 1.5.0 (2026-11-25): visitor scanning removed; only proof from the website (pages, Google Tag Manager, empty cookie jar in "Scan now")

## Later (not in scope for 1.0)
- Geo-targeting (different banner per region)
- IAB TCF v2.x / Google-certified CMP
- Multisite network-level settings
- Block editor block for the cookie policy
- Consent sharing across subdomains
- "Do Not Sell or Share" link mode for US state laws
- Server-set consent cookie (Safari caps JavaScript-set cookies at 7 days)
