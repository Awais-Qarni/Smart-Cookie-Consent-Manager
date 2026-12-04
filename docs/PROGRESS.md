# Progress log

Newest entry first. Every session ends with an entry: **Done / Next / Notes & blockers**.
Anyone (human or AI) continuing the work should start from the latest "Next".

---

## Current status

- **Version:** 1.5.2 (1.5.1 is live on the owner's production site, WP Engine + NitroPack)
- **Branch:** `feature/v1-build`, merged into `main` by pull request
- **Phase:** 5b done (see `ROADMAP.md`); 1.3.0 admin redesign after production feedback
- **Last updated:** 2026-12-04 (session 17)
- **Tests:** unit 33, WP-CLI 266, visitor e2e 116, admin e2e 132, all passing on **MySQL 8.4
  and MariaDB 11.4**, no PHP notices under WP_DEBUG; WordPress.org
  Plugin Check clean on the release files except the requested `mailto:` Author URI

---

## 2026-12-04 — Session 17 (1.5.2: export / import consent records)

**Why:** records are lost when a site is replaced by a copy, moved or restored (the owner's case: a
staging copy pushed over live).

**Done:** Tools → Export / import consent records (next to settings). `SCCM_Consent_Log::import_csv()`
/ `import_batch()` / `import_row()`: header check, every value checked (real UTC time, not in the
future), duplicates skipped (consent ID + time + choice, also inside one file), this site's IP
setting and retention applied, page of another domain kept (was emptied), batches of 200. No
per-record "imported" mark (owner: after the copy goes live they are the site's own records);
`sccm_import_log` (last 10) listed in Tools; action `sccm_records_imported`;
"Importing…" button state; upload limit shown. UI: red delete buttons, confirm before purge, Export
CSV disabled at 0, wider search, Records → Tools link, export file names with the site host. Help, README,
readme.txt, FEATURES, ARCHITECTURE, HOOKS, AGENTS aligned; stale visitor-scanning text removed.

**Owner's staging test (copy live → staging, import live export):** staging showed 8 more records
than live. Checked both exports: no duplicates; the 8 were stored on the staging site itself by its
own visitors (staging copy made on 2026-11-24, records 510–538 there). The import found 0 doubled.
Import showed its message there (709 rows, 7 s, one query per row then; now batched). Tests:
unit 33, WP-CLI 266, visitor e2e 116, admin e2e 132.

**Next:** owner merges PR #15 and installs 1.5.2.

---

## 2026-11-25 — Session 16 (1.5.0: visitor scanning removed, proof only)

**Production:** the change email added `_clck` (Microsoft Clarity) "found in visitors' browsers on
/blog/, /services/…/data-migration/". Both pages with every category allowed set only `_ga` /
`_ga_<id>`; the GTM container has only the Google tag. Third false finding from browsers (after
Intercom/Hotjar and Microsoft Ads). The owner decided to remove visitor scanning.

**Done:** removed: front-end reporter, `/sccm/v1/report` + `sccm_report` ajax, `store_report()`,
`is_wordpress_user_browser()`, candidates / `min_visitors()`, `note_page()` / found-on (1.4.4),
`record_unconfirmed()` / browser-only marks, settings `scanner_client` / `learn_*` (DB v7 deletes
their data). Added proof: `site_services` from the server scan (`add_service_hit()`),
`analyse_gtm()` (container patterns + G-/AW-/UA- IDs), `proven()`, `not_loaded()` (scan report
"Not loaded by your website"), empty cookie jar in scan mode (`sccm-boot.js` getter). Tests:
unit 33, WP-CLI 256, visitor e2e 116, admin e2e 130 (MySQL 8.4).

**Live test (1.5.0 deployed):** "Scan now" on prima.systems, 63 pages: nothing added, nothing for review, 3 cookies only in the admin browser not listed, but GTranslate named "not loaded" (its plugin loads the service from the site's own float.js). **1.5.1:** library key `plugins` (GTranslate: `gtranslate/gtranslate.php`); `proven()` is true when one is active. WP-CLI 256. **Live test (1.5.1 deployed):** "Scan now", 63 pages: nothing added, nothing for review, 3 admin-browser cookies not listed, GTranslate no longer named "not loaded".

**Next:** none open; watch the next change emails.

---

## 2026-11-16 — Session 15 (1.4.4: where a reported cookie was seen)

**Production:** the change email added `_uetsid` / `_uetvid` (Microsoft Advertising) "found in
visitors' browsers". Checked: none of the 107 published pages/posts (cache bypassed), the GTM
container (only the Google tag), the 3 Elementor custom-code snippets, the 12 plugins or the 81
admin pages loads bat.bing.com; the owner's browser does not have the cookies. Source unknown
(likely something in those visitors' browsers). **Done:** `SCCM_Cookies::note_page()` keeps the
path of the page a report came from (option `sccm_found_on`, 3 per cookie, own host only, no
query string); shown in the email and the Cookies tab; forgotten on delete. WP-CLI 268.

**Next:** if the cookies are reported again, the page is now visible.

---

## 2026-11-13 — Session 14b (1.4.3: legend colours in Outlook)

**Done:** `swatch()` returns a coloured `&#9632;` instead of an empty inline-block box (Outlook
showed the legend without colours). WP-CLI 263.

---

## 2026-11-13 — Session 14 (1.4.2: weekly report readability)

**From the owner (report seen in Outlook):** blurry serif font, 69% + 28% left 3% unexplained,
arrows not coloured, alignment and spacing. **Done:** font on every text + `[if mso]` rule;
`change()` → ▲ green / ▼ red / "No change" with "Last week: …" on its own line; "The other N%: …"
line; margins → padding and spacer rows. WP-CLI 262, admin e2e 137.

**Next:** owner installs 1.4.2 and checks the report in Outlook.

---

## 2026-11-12 — Session 13b (1.4.1: report in the background, autoloader)

**Found on production (1.4.0):** (1) right after the update the Settings tab stopped once with
"Class SCCM_Report not found" (cached old main file with the new view); (2) "Send report now"
loaded 30 s and the email failed: Microsoft Graph timed out (cURL 28), during a Microsoft email
outage confirmed by the owner's admin. One recipient.

**Done:** `SCCM_Report::queue()` / `start()` / `work()` (job option, cron steps of 15 s, follow-up
event, stopped step noted, stale job after 15 min), `SCCM_Scanner::send_one()`, Settings shows the
progress, autoloader in the main file. Tests: WP-CLI 258 (queue, steps, stopped step, stale job,
failures, autoloader probe), admin WR2 with a mail service that takes 3 s per email (the button
answers in ~1 s). Unit 33, visitor e2e 120, admin e2e 137.

**Next:** owner installs 1.4.1; "Send report now" again once Microsoft mail works.

---

## 2026-11-12 — Session 13 (1.4.0: weekly consent report)

**Done:** design approved by the owner (mock with sample data, desktop + phone), then built as
`SCCM_Report` (includes/class-sccm-report.php): data from the consent log (56 days in one query,
`daily()` got a last-day argument, new `category_counts_between()`), email of tables (palette
validated; "Denied" orange instead of gray), sent per recipient through the now public
`SCCM_Scanner::mail( $build, $option )`, Monday schedule from the daily check (once per ISO
week; the first check after an update only notes the week), setting `report_enabled`,
"Send report now" (`send_report` action) with the result shown, Help tab line. Checked with
2,967 sample records on the local site (light, dark, phone, on request). Unit 33, WP-CLI 250,
visitor e2e 120, admin e2e 137.

**Next:** owner installs 1.4.0 and clicks "Send report now" to see the first report.

---

## 2026-11-10 — Session 12b (1.3.6: one cookie for everything)

**Done:** owner asked that all plugin data in the browser live in one cookie. The
sessionStorage notes `sccm_reported` / `sccm_ajax` moved into `sccm_consent` → `x.r` / `x.a`
(one day; `readNote()` / `writeNote()`, `writeCookieObject()` expires at `t + days`, notes-only
cookie has no expiry). Live site: 1.3.5 installed; the 7 wrong rows deleted (Intercom ×3,
Hotjar ×2, `_gid`, `wp-settings-*`), Mixpanel ignored. Tests: visitor R3 (note in the cookie,
banner still shows, no second report, getConsent without x), admin TR6 (no own storage keys).
Unit 33, WP-CLI 225, visitor e2e 120, admin e2e 132.

**Next:** merge the PR (the CLI merge was blocked by the permission check; the owner merges).

---

## 2026-11-10 — Session 12 (1.3.5: admin-area cookies, email per recipient)

**Found on production:** the daily email added `intercom-*` (3), `_hjSession*` (2), `_gid` and
`wp-settings-*` automatically. The live site sets none of the first six: with every category
allowed it sets only `_ga`, `_ga_<id>`, `nitroCachedPage`, `sccm_consent`; none of the 154
sitemap pages and not the GTM container loads Intercom or Hotjar (GA4 sets no `_gid`). The
owner's browser had `intercom-*-d5v9p9vg` from NitroPack's settings page (`window.Intercom`
there). No "Scan now" since 4 Nov, so they came from visitor reports: staff browsers logged out
still carry admin-area cookies and counted as visitors. The 1.2.2 fix covered "Scan now" and
logged-in users only.

**Done:** `reportUnknown()` skips browsers with `wp-settings-*`; `SCCM_REST::store_report()`
ignores `is_wordpress_user_browser()` (logged in, valid login cookie for REST without a nonce,
`wp-settings-*` cookie) and reports listing `wp-settings-*`; `SCCM_Frontend::scan_as_visitor()`
builds scan pages with user 0. Email: one `wp_mail()` per recipient, footer with the own address
and the site address, header "NAME · address", per-cookie origin (`queue_alert(…, $origin)`:
scan | visitors | admin_browser). New tests reproduce production: with the old code SB1 (a
logged-out staff browser) adds `intercom-id-*`, BU4 (admin-only chat during "Scan now") adds it,
SB3 (REST login) adds it, E1 shows the other recipients; all pass now. Unit 33, WP-CLI 225,
visitor e2e 120, admin e2e 132 (MySQL 8.4).

**Next:** owner installs 1.3.5, then deletes the 6 wrongly added rows (3 × Intercom, 2 × Hotjar,
`_gid`) under Compliance → Cookies; `wp-settings-*` is a real WordPress cookie and may stay.

---

## 2026-11-03 — Session 11 (1.3.4: no 401 before admin-ajax.php)

**Request:** prima.systems has ASE "Disable REST API" on, so every choice first got a 401 from
`/wp-json/sccm/v1/consent` (console error) before the admin-ajax fallback saved it.

**Done:** `SCCM_REST::transport()` → `rest.transport` in the visitor config; `post()` in
sccm-frontend.js goes straight to admin-ajax.php for `ajax` (`rest_status=skip`) or after a
401/403/404 earlier in the visit (`sessionStorage.sccm_ajax`). Detection: the
`rest_authentication_errors` filter run as a logged-out request to `/sccm/v1/consent` (user and
login cookies swapped and restored, core cookie check left out) plus the ASE option while ASE is
active; stored in `sccm_rest_check` (1 hour; 30 days when browsers reported 401/403/404 and
admin-ajax.php worked); checked again on plugin (de)activation and settings changes; a changed
answer clears page caches. Setting `log_transport` (Automatic / REST API / admin-ajax.php only)
with a "Right now" note; Consent Records explains it. Checked against the real ASE 9.3.1 code
(its callback reads `rest_route` and accepts the login cookie, hence the simulation) and on the
local site with ASE installed: the same 401 as production, then only `admin-ajax.php` 200, no
console error, record saved; deactivating ASE switches back to REST. A working REST request
answers 201, not 200. Unit 33, WP-CLI 217, visitor e2e 116, admin e2e 118 (MySQL 8.4).

**Next:** owner installs 1.3.4 and purges NitroPack + WP Engine (1.3.3 already clears them when
the asset files change, so a manual purge is only a safety step).

---

## 2026-10-28 — Session 10d (1.3.3: no banner on cached pages after an update)

**Found on production:** after installing 1.3.2, prima.systems showed no banner. NitroPack and
Cloudflare served pages cached before the update; they asked for
`uploads/sccm-assets/sccm-frontend.393027daa5.js`, which `SCCM_Plugin::asset()` had deleted when
it made the new copy, so the script was a 404. An uncached page used the new file and worked.

**Done:** `SCCM_Plugin::asset()` keeps old copies (`retire_old_copies()`, option
`sccm_asset_retired`, deleted 30 days after being replaced) and fires `sccm_assets_changed`, on
which `SCCM_Cache` clears the page caches. New WP-CLI checks simulate the stale cache: fetch a
page, "update" (change the file time), then every asset URL in the old page must still return
200. With the old code that check fails with the same 404 as production. WP-CLI 199, unit 33,
visitor e2e 116, admin e2e 104 (MySQL 8.4).

**Next:** owner purges NitroPack + WP Engine once now (the 1.3.2 files are already gone), then
installs 1.3.3; from 1.3.3 on, updates need no manual purge.

---

## 2026-10-28 — Session 10c (1.3.2: cookie list alignment)

**Done:** the per-category cookie tables (`.sccm-cookie-list`) share a `<colgroup>` with fixed
widths (`table-layout: fixed` from 783px), long names wrap (`overflow-wrap: anywhere` on the
name only); below 783px each row is a block with `data-label` captions. Admin e2e 104/104.

**Next:** owner installs 1.3.2.

---

## 2026-10-28 — Session 10b (1.3.1: Dashboard layout, Cookie Policy page duplicates)

**Done**
- Admin full width (`.sccm-admin` max-width 1100px removed). Dashboard: hero box removed; the
  banner status is the "Cookie banner" card (`.sccm-card--banner`); a switched-off banner shows
  a warning panel first (`.sccm-dash-off`) with "Switch on"; "Needs your attention" only with
  items. Unused hero / "all good" CSS removed.
- Duplicate Cookie Policy pages (owner reinstalled with "delete all data" several times):
  `SCCM_Shortcodes::policy_page()` / `find_policy_page()` link the oldest published page with
  `[sccm_cookie_policy]` again (activation, Dashboard, Reset, "Create the page"). Chosen over
  deleting the page on uninstall: the page is the owner's content (edits, menus, SEO links).
- Reset now saves the settings autoloaded (was `false`: an extra query per page view).
- Tests: WP-CLI 191 (+3), admin e2e 104 (+4).

**Next:** owner installs 1.3.1. Extra Cookie Policy pages already on the site can be deleted
(the plugin keeps the one linked in Settings; it uses the oldest when none is linked).

---

## 2026-10-28 — Session 10 (1.3.0: admin redesign, banner version, audit)

**Owner's requests (production feedback)**
1. Daily email with "0 / 0" for `www.google.com`: it was a `<link rel="preconnect">` hint.
   Hints (preconnect, dns-prefetch) are no longer third-party files (`analyse_html()`); the
   email leads with "N new third-party file(s)" when only files changed, uses the admin name
   "Other third-party files" and says where to look.
2. Menu "Compliance" with a flyout submenu per tab (`add_submenu_page` links to `&tab=`,
   `submenu_file` filter); page title "Smart Cookie Consent Manager".
3. Help as the last tab (`views/tab-help.php`, `help.php` removed); "How it works" and the
   developer reference moved there; old `#help` links redirect.
4. Dashboard redesign with inline SVG charts (`SCCM_Admin_Charts`; data from
   `SCCM_Consent_Log::daily()`, `category_counts()`).
5. "Version" → "Banner version" everywhere: history option `sccm_version_history`
   (`bump_version( $reason )`, `version_note()`), Records box/filter/"older" mark, About tab,
   Tools, Dashboard, CSV `banner_version`.
6. Security audit + code quality: all admin-post / AJAX handlers check cap + nonce (18/18 +
   4); every query prepared; output escaped (SVG helpers escape every value). Fixed: records
   claiming a future banner version, array values in records/reports/scan reports (PHP
   warnings), reports from logged-in users now ignored server-side, import size/row limits.
   Quality: one shared `SCCM_Consent_Log::WHERE`, keyset-paged CSV, `SCCM_Admin::current_tab()`,
   unused CSS (`.sccm-bars`, `.sccm-steps`, help panel) removed.

**Notes:** the first WP-CLI run had 4 failures caused by an overdue WP-Cron scan running at the
same time on the dev site (scan lock held, its version bump in between); re-runs 188/188.
`bump_version()` is read-modify-write: two simultaneous bumps can share a number (rare,
harmless; not changed).

**Next:** owner installs 1.3.0, checks the menu, Help, Dashboard and Consent Records.

---

## 2026-10-27 — Session 9c (1.2.3: Google Maps → Marketing)

**Done** (owner approved; only the Google Maps part of local branch `backup/compliance-changes`)
- Library: `google-maps` moved to the Marketing section (NID is also used by Google for ads);
  Preferences description without "embedded maps".
- DB v6 `upgrade_to_6()`: rows of service `google-maps` in Preferences → Marketing, except
  `source = manual`; no re-ask; fires `sccm_cookie_list_changed` (page cache clear).
- WP-CLI checks: library + blocking rule + description + upgrade (176).
- Owner confirmed `test_cookie` (DoubleClick) stays in Marketing.

**Still open (owner's decision):** the rest of `backup/compliance-changes`: Google's documented
durations (IDE 13 months, test_cookie 15 minutes, _gcl_* 90 days) and the storage guard.

**Next:** owner installs 1.2.3 on production.

---

## 2026-10-27 — Session 9b (1.2.2: admin-browser cookies in "Scan now")

**Problem (production):** the review list showed `intercom-device-id-d5v9p9vg`,
`nitropack_preview_mode`, `nitropack_webhook_sync`. The site has no chat; they come from the
admin's browser (NitroPack dashboard). The browser scan read every cookie of the admin's
cookie jar. The owner rejected a list of admin-only cookies (cannot cover thousands of sites).

**Done**
- Proof rule: `runScan` notes the browser's cookie names before the scan; a cookie counts when
  a page writes it (`document.cookie` / `cookieStore.set` wrapped in scan mode) or it is new.
  The rest is `unconfirmed` → `SCCM_Scanner::settle_unconfirmed()`: learning on → left to
  visitor reports; learning off → `SCCM_Cookies::record_unconfirmed()` (pending, marked via
  option `sccm_browser_only`, note in the inbox). Result message counts them.
- Library: `intercom-device-id-*`. Help, FEATURES (9), ARCHITECTURE, TESTING I11/I12.
- Tests: admin e2e BU1–BU3 (fixture option `sccm_test_once`: a cookie set only when missing).

**Next:** owner installs 1.2.2, ignores the three cookies already waiting, runs Scan now.

---

## 2026-10-27 — Session 9 (production hotfix 1.2.1: "Scan now" HTTP 400)

**Problem (production, WP Engine):** "Scan now" ended with "The scan could not finish: HTTP 400".
The scan token was a transient; with WP Engine's Memcached object cache, transients live only in
memory. Cookies found during the scan → `SCCM_Cache` cleared caches → `WpeCommon::purge_memcached()`
emptied the object cache → token gone → `ajax_scan_report` answered 400 "The scan took too
long", and the admin JS showed only "HTTP 400". Never seen locally: the dev stack has no object
cache, so transients were in the database.

**Done**
- Scan tokens (`sccm_scan_tokens`, own expiry) and scan lock (`sccm_scan_lock`) are options;
  admin messages are user meta (`sccm_notice`). No cross-request state in transients any more
  (rule written down in ARCHITECTURE.md → Page caches).
- `SCCM_Cache` clears page caches only (no WP Engine Memcached purge, W3TC page cache flush
  instead of flush all); scan steps `defer()` the clear, the final report `release()`s it, so one
  clear per scan.
- Admin JS: `ajax()` / `failReason()` show the server's message or what the status means
  (expired nonce, firewall, server error, no answer); retries 0/429/502–504 twice.
- Regression test admin e2e BS5/BS6: a mu-plugin simulates a host whose cache clears drop all
  transients (old code: scan never finishes, reproduced; new code: passes), plus readable errors.
- Version 1.2.1, readme.txt, CHANGELOG, .pot regenerated.

**Next:** owner installs 1.2.1 on production (replace current), purges NitroPack + WP Engine
caches, runs Scan now.

**Notes:** the dev stack should get a persistent object cache for future runs (BS5 covers the
scan; other features are not yet run with one).

---

## 2026-10-21 — Session 8 (compliance review, point 6: retention)

**Done** (only point 6, as the owner asked)
- Real durations: the server scan reads `Set-Cookie` Max-Age / Expires
  (`SCCM_Scanner::header_lifetime()`), the browser scan wraps `document.cookie` in scan mode and
  notes the lifetime scripts give (`__sccmScanCookies`). `SCCM_Cookies::record_lifetime()` replaces
  only a library value, an empty value or its own earlier measurement (option
  `sccm_measured_durations`); hand-added rows and typed durations stay. Third-party cookies
  cannot be measured and keep the library value.
- `sccm_consent` duration from `consent_expiry_days`; local storage "No expiry date (stays until
  cleared)" (DB v5 converts "Persistent").
- Fixture: `_ga` now has `max-age` 395 days, so the admin e2e scan proves "13 months".
- Tests: WP-CLI 165, admin e2e 68, visitor e2e 115; MySQL 8.4 and MariaDB 11.4.
- Fixed: Banner → "Provider name for your own cookies" was ignored (rows store "This website");
  `SCCM_Cookies::display_provider()` maps it for the banner details and the policy page (WP-CLI 169).

**Not done (owner's decision pending):** NID → Marketing, storage guard (local branch
`backup/compliance-changes` has a tested version).

**Next:** owner installs on staging, runs Scan now, checks the Details tab.

---

## 2026-10-08 — Session 7b (owner feedback: learning settings, IP display)

**Done**
- "Learn from visitors" thresholds are settings: `learn_visitors` (default 2, 1–50) and
  `learn_days` (default 14, 1–90), under Settings → Cookie scan and email alerts.
  `SCCM_Cookies::min_visitors()` reads them; `MIN_VISITORS` stays as the default.
- Shortened IPs show the hidden part as `***` (`203.0.113.***`, `2001:db8:85a3:****:…`) instead
  of `0`; DB version 4 converts old records (`a.b.c.0`, `a:b:c::`).
- New IP mode `full`; settings text explains GDPR. Search box on Consent Records takes an IP
  address and matches the full, shortened and coded forms (`SCCM_Consent_Log::ip_forms()`); a
  shortened record matches every address of its /24 (IPv6: /48).
- Fixed in passing: `SCCM_Install::remove_all_data()` now clears the cookie-list request cache
  (`SCCM_Cookies::flush()`), so reinstalling in the same request seeds the plugin cookie again.
- Tests: WP-CLI 155 (IP modes, search, upgrade, thresholds), admin e2e 66; all suites pass on
  MySQL 8.4 and MariaDB 11.4, debug.log clean.

**Next:** merge `feature/v1-build` into `main` (PR), staging test, release 1.2.0.

---

## 2026-10-08 — Session 7 (pre-production review, MySQL 8)

**Set-up:** portable MySQL 8.4.11 (strict sql_mode, port 3307) added next to MariaDB in
`workspace/sccm-dev`; wp-config switches with the marker file `wp/use-mysql`. All suites run on
both databases.

**Review (features → security)**
- Every acceptance criterion of FEATURES.md mapped to tests; gaps filled: asking again (version,
  expiry, Deny grace period, damaged cookie), GPC over a stored "Allow all", keyboard focus trap
  and ARIA, right-to-left, optimiser attributes, CSV export, settings export/import (and a
  foreign file refused), "Ask all visitors again", retention purge, validation of what browsers
  send, per-IP limit, deactivate (jobs removed) and uninstall with "delete data" (tables,
  options, jobs, asset copies removed).
- Security: all inputs mapped (admin-post, AJAX, REST, admin-ajax fallback, shortcodes, GET);
  every visitor-controlled value is escaped where shown; a Subscriber with valid nonces of their
  own gets 403 on every admin action and scan request; WordPress.org Plugin Check clean on the
  release files (only the requested mailto: Author URI); no PHP 8-only syntax (static scan).
- **Fixed:** anonymous reports of a known service cookie were added at once and re-asked every
  visitor (abuse: re-show everyone's banner, list unused services). Now two visitors needed and
  no version bump from reports. **Fixed:** `substr()` → `mb_substr()` for stored text (a value
  cut inside a multi-byte character makes MySQL refuse the insert → lost consent record).
- Not tested here: PHP 7.4 at runtime (owner chose not to install it; static check only),
  multisite, real WP Engine/NitroPack (staging test by the owner).

**Next:** owner installs the zip on staging, purges caches, quick checks from TESTING.md, then
merges `feature/v1-build` into `main` and goes live.

---

## 2026-10-06 — Session 6 (owner feedback round 4 + production hardening)

**Set-up:** the project now also runs on the owner's Windows PC: portable PHP 8.3 + MariaDB
11.4 + WordPress 7.1 + WP-CLI in `workspace/sccm-dev` (outside the repo; start/stop/env scripts
there). Windows notes added to `tests/e2e/README.md`. Commit `84b9693` made the e2e runners
work on Windows (output path, `SCCM_WP` pointing at `wp-cli.phar`).

**Root causes found**
- Cookie Policy page unreadable on the owner's dark theme: the list was `.sccm-root`, so it got
  the banner's dark text colour (`--sccm-text`) and font size.
- "Policy page must update after a scan": the shortcode was always current, but page caches
  (NitroPack, WP Engine) kept serving the old copy. Same for banner texts/cookie list.
- About tab "Your current choice: Allowed all" without agreeing: it was the banner **preview**
  (`/#sccm-banner`) shown to the owner, who had clicked Allow all earlier; the preview rendered
  the stored choice.
- Buttons looked different per theme and lost their bold: theme rules (`.elementor-kit-N
  button:hover` …) beat `.sccm-btn`, and our own `.sccm-root button { font: inherit }` (higher
  specificity) wiped `font-weight: 600`.
- "Allow selection" wrapped: three equal columns in a 460px corner box are narrower than the text.
- Email "broken": dark-mode inversion (Outlook / Gmail apps) turned the dark header into a light
  block, and Outlook ignores padding on `<a>`, so the button lost its padding.

**Done**
- Policy list follows the theme (no `.sccm-root`, `currentColor` lines, only cookie names break);
  "Hide the sidebar on the Cookie Policy page" (default on; widget sidebars emptied; Astra /
  GeneratePress / OceanWP no-sidebar layout); body class `sccm-policy-page`.
- `SCCM_Cache` (new): clears page caches of WP Engine, NitroPack, WP Rocket, LiteSpeed, W3TC,
  WP Super Cache, WP Fastest Cache, SiteGround, Breeze, Hummingbird after settings saves, version
  bumps and cookie list changes (`sccm_cookie_list_changed`); once per request, visitor-caused
  clears throttled to 5 min (rest via WP-Cron); every call guarded.
- Button order: 4 options (`accept_reject` default, `reject_accept`, `accept_first`,
  `reject_first`); Customize takes Allow selection's place. DB version 3 maps saved old values
  so the compact banner looks as before.
- Theme isolation: dialogs + widget in `<div id="sccm-app">`, all CSS scoped to it; buttons
  `nowrap`, `fitButtons()` stacks them (equal width) when they do not fit; detailed style in
  wide bars: buttons right-aligned at natural equal width; compact bar: equal columns.
- Preview = first visit (switches off, "no choice yet", also in its Customize window).
- Removed the "Show details" link (and its text setting).
- Email rebuilt: light design that survives inversion, `color-scheme` + dark-mode CSS
  (Apple Mail, Outlook.com `[data-ogsc]`), Outlook-safe button, dark-mode label colours.
- Hardening: AMP pages skipped; more page-builder editors skipped; Dashboard warns when another
  consent plugin (Cookiebot, Complianz, CookieYes, Borlabs…) is active; `.pot` generated with
  translator comments for every placeholder; Custom CSS help names the real selectors.
- **Emails (owner: "no auto email arrives")**: root causes: one daily WP-Cron job at a random
  time (2 h after activation), listed addresses replaced the admin, failures were silent. A
  per-scan report was built first, then replaced at the owner's request by one simple rule:
  `sccm_daily_event` at the chosen hour (`alert_hour`, default 9, site time zone) sends one email
  only if `sccm_pending_alert` holds changes (≈ last 24 h); no changes, no email. Scheduled scans
  run one hour earlier. Recipients = admin (`alert_include_admin`) + listed. No admin links or
  buttons in the email (recipients may have no account). Last result in `sccm_last_mail`
  (Settings); unsent changes stay queued. Unclassified resources queued only when new.
- Tests: unit 33/33, WP-CLI 101/101 (was 56), e2e 99/99 (was 76; new: four orders × two styles,
  preview, hostile theme CSS, one-line buttons, long translation stacking, wide-bar width,
  policy on a dark theme), admin e2e 38/38 (was 35; daily email after a scan, delivery status). All suites also run with `WP_DEBUG` on: no PHP
  warnings, notices or deprecations from the plugin (WordPress 7.1, PHP 8.3).

**Round 5 (same day): adaptive scan, version 1.2.0, vertical bar buttons**
- Scan plan (`SCCM_Scanner::urls()`): budget from the number of published pages (≤ 40 → all;
  else 40 + 2·√(n − 40), max 80), main pages → one per content type → sub / sub-sub pages
  round-robin per parent → recent content. Scans run in steps (`begin/step/finish`, state in
  `sccm_scan_state`): "Scan now" one AJAX step at a time + browser frames 3 in parallel;
  scheduled scans continue via `sccm_scan_continue_event`; no-JS "Scan now" 40 s + background.
  Tested for real: 143-page site → 60-page plan, Scan now 104 s; slow host (0.7 s/page) cron
  scan = 4 runs of ≤ 21 s.
- Compact top/bottom bar: buttons in one vertical column (right of the text from 700 px).
- Version 1.2.0 (header, `SCCM_VERSION`, readme Stable tag, package.json); Author URI
  `mailto:reachoutawais@gmail.com`; CHANGELOG `[Unreleased]` → `[1.2.0] - 2026-10-06`.
- Tests: WP-CLI 111/111, e2e 102/102, admin e2e 38/38.

**Round 6 (same day): final review before going live**
- WordPress.org Plugin Check (installed on the test site) on the release files: 155 findings on
  the repo folder (mostly tests/docs/dotfiles, not shipped) → release files clean except the
  owner's `mailto:` Author URI (WordPress.org requires a web URL there; kept on request).
- Security: CSV injection in the records export fixed (`csv_cell`); admin notices moved from
  `?sccm_msg=` to a per-user transient (no spoofed messages); nonce checked in every handler;
  all SQL prepared with `%i` table names (Requires at least 6.2); record filters as one fixed
  statement; banner HTML texts `wp_kses`'d before output whatever the source.
- Bug found by WP_DEBUG: a scan step + a page timeout could exceed a 30 s PHP limit (fatal).
  Steps now size themselves from `max_execution_time`; tested with a 2 s/page slow host.
- GA4-by-ID uses Google's snippet (no raw script tag); new admin e2e check for Strict/Advanced.
- Dead-code sweep: no unused PHP functions or texts; removed `.sccm-linkbtn` CSS, `.gitkeep`.
- Tests: unit 33/33, WP-CLI 120/120, e2e 102/102, admin e2e 41/41, no PHP notices with WP_DEBUG.

**Round 11 (2026-10-06): the real cause — MySQL strict mode**
- The new diagnostics showed it: "Test record saving" → Database OK, admin-ajax OK, but the list
  said "Incorrect DATETIME value: ''". Records WERE saved; the list query (rewritten in round 6
  as one fixed statement) compared `created_at` with '' for unset date filters. MySQL 8 strict
  mode (WP Engine) refuses that; local MariaDB accepts it, so the tests passed.
- Fix: unset filters use match-everything values (LIKE '%', 1000-01-01 … 9999-12-31); WP-CLI
  check on the generated SQL; tests reset the per-IP limit counters; the test button's
  loopback carries a one-time pass past the visitor rate limit.
- Lesson: the local stack is MariaDB; consider a MySQL 8 test database for SQL changes.

**Round 10 (same day): records still empty; REST API blocked on purpose by the owner**
- The owner's notice (REST 401) proves the admin-ajax fallback reached the plugin, so the record
  was refused after arriving; the reason was not visible. Now: `sccm_consent_problem` keeps the
  reason of the last refused record (shown in red on the Records tab), a database read error is
  shown too, a missing table is recreated on the next record, the fallback also sends plain
  `f_*` fields (firewalls that change JSON), and **Test record saving** (admin-post
  `test_record`) checks the database and an admin-ajax loopback, deleting its test records.
- Tests: WP-CLI 122/122, admin e2e 53/53 (CR6 changed JSON, CR7 test button).
- Next for the owner: update, purge caches, click Test record saving, then Allow all in a
  private window; if still empty, send the red notice text.

**Round 9 (same day): "consent records stay empty" on staging**
- Locally records worked (REST 201, row listed). Likely causes on WP Engine staging, all fixed:
  the banner posted with `credentials: 'omit'`, so a password-protected staging site (HTTP
  auth) refused it; the absolute REST URL in a page cached under another domain / scheme could
  be blocked (mixed content, other host); a security plugin or firewall may block the REST API.
- Fix: same-origin credentials, same-site (relative) URLs, admin-ajax fallback
  (`sccm_consent` / `sccm_report`) on any REST failure except 400/429, `sccm_rest_problem`
  note + notice on the Consent Records tab, help text when the list is empty; consent rate
  limit 60/h per IP.
- Tests: admin e2e 51/51 (CR1–CR5: stored and listed, sent with credentials, same-site URL,
  REST blocked → saved via admin-ajax + notice, empty-list help).
- Owner: after updating, purge NitroPack + WP Engine caches (old cached pages carry the old
  script), then test in a private window.

**Round 8 (same day): small admin fixes, then pull request**
- Help button in the top right corner of the header.
- Removed the "Add rule" form in the scan report and its handler: it saved a rule under
  Settings but the report looked unchanged, so it seemed to do nothing. Rules are added under
  Settings → Blocking and Google.
- Fold-out panels: full-width tables and text areas keep the 20 px right padding.
- Docs brought in line with the code (README, FEATURES, ROADMAP, PERFORMANCE sizes).

**Round 7 (same day): "Scan now stops when I switch tab or leave the page"**
- Causes: background tabs slow page timers (the settle loop crawled); leaving the page killed
  the browser part and left the server part half-done (nothing continued it).
- Fix: Web Worker timers; reports every 3 pages; `sccm_browser_scan` state + resume endpoint
  (any plugin page continues, heartbeat avoids two tabs, take-over after 45 s); "Leave site?"
  prompt + sendBeacon on pagehide; server part kept alive by cron (`keep_alive`) with a lock.
- Tests: admin e2e 44/44 (new S1–S3: leave mid-scan after 6 of 19 pages → resumes on the
  Dashboard and finishes 19/19, no state left).

**Next**
1. Owner: update the plugin on staging (purge NitroPack + WP Engine once more for this update),
   deactivate Cookiebot there if it is still active (the Dashboard now says so), check the
   banner in a private window, the Cookie Policy page, and the sample email in dark mode.
   Click "Send me a sample email" and look at the "Last email" line under it: if it failed, or
   nothing arrives (also check spam), the host needs an SMTP plugin (e.g. WP Mail SMTP).
2. Then Cookies → Scan now and compare with Cookiebot (as in session 5).
3. Before a public release: run the official Plugin Check plugin and the test suites on PHP 7.4
   (minimum version; only PHP 8.3 was available here), then tag 1.0.0.

**Notes & blockers**
- Cache clearing covers the listed plugins/hosts; a CDN in front of the site (e.g. Cloudflare
  APO) must still be purged by hand or from `sccm_cache_purged`.
- "Never breaks on any site" cannot be proven; the risky parts (theme CSS, page caches, other
  CMPs, AMP, builders, optimisers) are now guarded and tested, and failures fall back to leaving
  the page untouched.

---

## 2026-10-05 — Session 5 (owner feedback: missing cookies, two different banners, Help button)

**Root causes found**
- Banner looked different logged in vs in a private window: the private window got an **old
  cached `sccm-frontend.js`** (NitroPack/CDN serve logged-out visitors from their own cache and
  ignore `?ver=`). Fixed for good with hashed copies in `uploads/sccm-assets/`
  (`SCCM_Plugin::asset()`). The owner must purge NitroPack + WP Engine caches once after this
  update; later updates change the file name by themselves.
- Missing cookies vs the first manual scan (PDF "Prima_Systems_Cookie_Details_1"): the PDF list
  was GA4 (`_ga`, `_ga_*`), Google Tag Manager, Google signals/Ads, NitroPack, GTranslate,
  Google Fonts, Cloudflare. All are now in the library (NitroPack and GTranslate were not).
  **Calendly was not in that PDF**; it was in the owner's Cookiebot screenshot, and it is found
  when a scanned page embeds it (Calendly sets its cookies on its own domain inside the embed).
  Cookies that need an interaction (e.g. `googtrans` after switching language) only appear once
  really set.

**Done**
- Banner style setting: **Compact** (default; Allow all / Deny / Customize, like the "incognito"
  look the owner liked) or **Detailed** (the tabbed banner). Customize opens the full window;
  closing it without a choice shows the banner again.
- Library: PHP session, NitroPack, GTranslate, Tidio, LiveChat, Klaviyo, Snapchat, Reddit,
  WPML; per-cookie category override (6th value); Google Ads audiences pattern.
- Scanner: menu pages first, 10 pages in the browser scan; scan diagnostics line on the Cookies
  tab ("Browser part: N pages opened…" or a warning).
- Help button aligned next to the title.
- Tests: unit 33/33, WP-CLI 56/56, e2e 76/76 (new compact checks M1–M3), admin e2e 35/35.

**Next**
1. Update the plugin on staging, **purge NitroPack and WP Engine caches once**, check the banner
   in a private window, then Cookies → **Scan now** (keep the tab open). The scan line must say
   "Browser part: N page(s) opened…".
2. Compare with Cookiebot's report; approve anything under Needs review.

**Notes & blockers**
- The browser scan cannot click (language switchers, chat buttons), so cookies set only after
  an interaction appear later via visitor reports or can be added by hand.

## 2026-10-05 — Session 4 (owner feedback on staging: design + scan)

**Root causes found**
- Admin "broken" layout, Help button and expiry dropdown not working: **stale cached CSS/JS**.
  Assets were versioned with `SCCM_VERSION` (unchanged 0.1.0), so WP Engine / the browser kept
  the old files. Fixed: `SCCM_Plugin::asset_version()` = version + file time.
- Scan listed only `__cf_bm` + `sccm_consent` while Cookiebot listed ~30: the server scan cannot
  run JavaScript, so it never saw script-set or third-party cookies.

**Done**
- Cookiebot-style dialog: Consent / Details / About tabs; Details = category accordion →
  provider accordion → cookie cards (name, purpose, maximum storage duration, type); About =
  explanation + choice/date/consent ID. Same dialog when reopened. Full-width category switches
  (2 × 2 in corner boxes and on phones). Default texts now "Allow all / Allow selection / Deny".
- Button order setting (Allow all first by default; Deny first available). Answer to the owner:
  with identical buttons either order is lawful; regulators judge equal prominence, and some
  prefer Deny first, hence the setting.
- Cookie settings button: corners = round icon; bottom centre / edges = "Cookies" text tab.
- Expiry: the days field only shows for "Another number of days".
- **Browser scan** in "Scan now" (see ARCHITECTURE.md → Browser scan); service library +
  third-party cookies (YouTube, Maps, Vimeo, Meta `fr`, LinkedIn, DoubleClick, Clarity,
  Cloudflare, reCAPTCHA) and new services (Calendly, Stripe, Elementor, WooCommerce order
  attribution).
- Cleanup: removed `banner_categories` setting, unused texts (`btn_manage`, `btn_save`,
  `prefs_*`, `always_on`, `show_cookies`, `saved`), the old modal code/CSS, the `_test` JS hook
  and `tests/e2e/widget-shots.mjs`.
- Tests: unit 33/33, e2e 69/69, WP-CLI 45/45, admin e2e 33/33 (includes a real browser scan that
  finds `_ga`, YouTube `YSC`, and an unknown script cookie + storage key).

**Next**
1. Update the plugin on staging (`primasystemstg`), open Cookie Consent once (no cache clearing
   needed now), click **Scan now** and keep the tab open until it finishes. Compare with
   Cookiebot's report on `primasystemmov`: expect the same services; names Cookiebot calls
   "unclassified" will be under **Needs review**.
2. If a service is missing from the library (e.g. a site-specific plugin), approve its cookies
   once or add it with the `sccm_services` filter.

**Notes & blockers**
- Still no access from the build environment to either site, Cookiebot, or the owner's browser
  extension, so the comparison with Cookiebot is from the owner's screenshots.

## 2026-10-05 — Session 3 (pre-staging changes, 10 requests)

**Done** (numbers refer to the owner's list)
1+6. **Admin simplified.** 9 tabs → 6 (Dashboard, Cookies, Banner, Settings, Consent Records,
   Tools). Dashboard = live status + "Needs your attention" to-do + 3 numbers + how-it-works.
   ⓘ **Help** panel on every page (`views/help.php`) explains how it works and every
   tab/button/option; the current tab's section opens. Old tab slugs still work.
2+5. **Cookiebot-style UI from public knowledge of Cookiebot** (see blockers): categories
   renamed Necessary / Preferences / Statistics / Marketing (keys unchanged); the four
   category switches are on the banner's first layer ("Reject", "Accept", "Allow selection",
   "Show details"); the details window has per-category cards.
3. **Performance review** → `docs/PERFORMANCE.md`. Done: non-blocking CSS, autoloaded settings,
   cheap admin badge, cached wildcard regex, bounded "Scan now", idle-time reporter. Tried and
   **reverted** a blocker pre-check (6.8 ms vs 1.55 ms: slower). Plugin overhead measured ≈ 0.5 ms
   per page view (noise level).
4. **Cookie list noise fixed** (root causes in the CHANGELOG): the 6 "active" were seeded
   WordPress login cookies; the ~30 "pending" came from browsers reporting every cookie and
   localStorage key (admin extensions etc.). Now: no WP login cookies, cookies-only reporting,
   never from logged-in users, ≥ 2 different visitors needed, cap 50, GA4 split from Universal
   Analytics, conditional cookies (`_fbc`…) only when seen, approve needs an explicit category,
   "Ignore all". DB version 2 cleans old noise on upgrade and schedules a re-scan.
7. **Widget**: bottom-left/right = round; bottom-centre / left-centre / right-centre = half-circle
   peeking from the edge, slides out on hover/focus (CSS only).
8. **Alert email**: HTML (tables + inline CSS) + plain-text, several recipients (one per line,
   max 10), "Send me a sample email" and "Send waiting alerts now" buttons.
9. **Consent ID**: was already a UUID in the cookie + log; now shown with the choice and date
   in the details window (Copy button), in the `dataLayer` event and `SCCM.getConsentId()`.
10. **Consent expiry** is a choice: presets, custom days (1–395) or 0 = browser session.
   Max stays 395: browsers cap cookie lifetime (~400 days), longer values would be cut silently.

**Tests**: `npm test` (33 unit), `npm run e2e` 65/65, `npm run test:wp` 31/31,
`npm run e2e:admin` 23/23, all against a real WordPress 6.5 + MariaDB built in the session
(WordPress via Composer, WP-CLI via Composer; see `tests/e2e/README.md`). The upgrade path
0.1.0 → this version was tested through a real front-end request.

**Next**
1. Install on staging and run `docs/TESTING.md` (new items D5, D6, E3, F5, I1–I4 are for this
   round). Look at the admin on a real site and compare the banner with the live Cookiebot one.
2. Check Cookies → "Needs review" after a day of real traffic: it should hold only genuine,
   unknown cookies (expect 0–3). If a real cookie never shows up, lower
   `SCCM_Cookies::MIN_VISITORS` or add it by hand.
3. Generate the `.pot` file; tag 1.0.0 after sign-off.

**Notes & blockers**
- The build environment could **not reach** `primasystemmov.wpengine.com` (egress policy) and
  has **no browser tool or Cookiebot login**, and the "attached docs" with the 11-cookie scan were
  not available. The Cookiebot-inspired parts follow Cookiebot's public conventions (category
  names, switches on the first layer, "Allow selection", consent ID/date), not a side-by-side
  review. A side-by-side review is still open (ROADMAP Phase 5b).
- Safari limits JavaScript-set cookies to 7 days, so consent for Safari visitors may be asked
  again sooner than the chosen period. A server-set cookie would avoid it (idea for "Later").
- Test tips: a long-running `php -S` keeps following an old plugin symlink target
  (`-d realpath_cache_ttl=0`); `pkill -f` can kill your own shell, match by exact name.

## 2026-09-28 — Session 2 (build v0.1.0)

**Done**
- Built the whole plugin (Phases 1–4): core, visitor side, server side, admin (9 tabs).
- Automated checks: `npm test` = lint + 33 PHP unit tests (blocker rewriting, wildcard
  matching, name validation, IP anonymisation), all passing.
- End-to-end: ran WordPress 6.5 locally (SQLite + `php -S`) with the tracker fixture
  (`tests/e2e/fixture-trackers.php`); `npm run e2e` → **40/40 checks passed**, covering:
  first visit/no tracking, equal buttons, Accept/Reject/Manage, release without reload,
  Consent Mode default + update, returning visitor, withdrawal (cookie deleted + reload,
  same consent ID), Esc/keyboard, menu link + shortcode opener, iframe placeholder, GPC
  (no banner, recorded as `gpc`, notice, switches locked), mobile layout, cookie policy page.
- Verified server side manually: consent log rows (IP anonymised), visitor-side scanner
  (unknown cookie + localStorage → Pending; `_ga`/`_fbp` → auto-added as known), server
  scan (detected Google Fonts, GA, YouTube, Meta Pixel), admin save/sanitise (expiry clamped
  to 395), CSV export, settings export, version bump, bad nonce → 403, logged out → refused.
- Fixed during testing: the switch's decorative slider captured clicks (added
  `pointer-events:none`).
- First install now schedules a scan 1 minute after activation so the cookie list is filled
  before most visitors consent.

**Next**
1. Install on the staging site; run `docs/TESTING.md` manual checklist with Compliance
   (especially GPC J1–J4, scanner email I3, cache K1, translation K2, import K4; these were
   not covered by the automated run).
2. Categorise the site's pending cookies in the Cookies tab; check the Scanner tab notes
   (fonts loaded from inside CSS cannot be blocked, self-host them).
3. Generate the `.pot` file (`wp i18n make-pot`).
4. Tag release 1.0.0 after staging sign-off.

**Notes & blockers**
- The local test environment's WordPress was a trimmed build without admin CSS/JS assets, so
  admin screens were checked for correct HTML/PHP only. Look at the admin UI on staging.
- A new known cookie found by the scanner (e.g. `_ga`) bumps the consent version when
  "Ask again when the cookie list changes" is on (by design, per feature 6).

## 2026-09-28 — Session 1 (planning)

**Done**
- Analysed requirements (12 features agreed with Compliance) and chose the architecture:
  static cache-safe HTML + browser-side consent state + server-side tag rewriting
  (see `ARCHITECTURE.md`).
- Wrote project docs: `AGENTS.md`, `CLAUDE.md`, `FEATURES.md`, `ARCHITECTURE.md`,
  `ROADMAP.md`, `TESTING.md`, this file.

**Notes**
- Plugin must stay generic (plug and play), with no site-specific names or code.
