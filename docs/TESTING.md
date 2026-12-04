# Testing

## Automated checks (run before every commit)

```bash
npm install          # first time only (dev dependency: Playwright)
npm test             # php -l on every PHP file, node --check on JS, PHP unit tests (tests/php/run.php)

# Need a development WordPress with the plugin active (see tests/e2e/README.md):
SCCM_E2E_URL=http://127.0.0.1:8080 npm run e2e                  # 116 browser checks (visitor side, incl. no report request from visitors, incl. everything the plugin keeps in the browser is in the sccm_consent cookie, the banner version in the About tab)
SCCM_WP=/path/to/wp npm run test:wp                              # 266 checks: consent records import (added, duplicates skipped also within a file, invalid / impossible / future lines, page of another domain kept, IP and retention settings applied, imported marked and kept, 450 rows in batches, export quote undone, round trip, wrong file refused), only proof from the website (no visitor reports; services in pages / Google Tag Manager; an extension's cookies not listed; unreadable container named), weekly report readability (legend colours as ■ characters, green/red arrows, tiles, the rest explained, font on every text, no margins), weekly report sent in the background (queued, one email per step, a stopped step, stale job, failures), classes load by name, weekly consent report (7 days ending yesterday, comparison week, per-category shares, 8 weeks, subject and sentence, tables only, own recipient, scheduled vs on-request footer, once per week, missed Monday, first check only notes the week, off / records off, empty week), 225 earlier checks: visitor reports from browsers of WordPress users (logged in, login cookie only, wp-settings-*) ignored, one email per recipient (own address only), website address and how each cookie was found in the email, how records are sent (REST blocked for visitors → admin-ajax.php, checked as a logged-out request to the plugin's route, administrator unaffected, ASE option only while active, browser-reported 401/403/404, owner's choice), banner files survive an update on cached pages (old copies kept, cache cleared), the existing Cookie Policy page is linked again (no duplicates), banner version history and filter, records hardening (no versions newer than current, no lists for values), dashboard numbers, speed hints not reported, the third-party-file email, Google Maps is Marketing (library, blocking, upgrade to DB v6), provider name of the site's own cookies, cookie list, "learn from visitors" settings, fake-report protection, scan plan, browser-scan rules, settings, daily change email, policy page, cache clearing, consent records (filters, validation, rate limit, retention, emoji URLs, self-repair), IP modes (shortened ***, code, full, none), search by IP, upgrades to DB v4 and v5, real cookie durations (format, Set-Cookie parsing, which rows a scan may update), consent cookie duration, CSV safety, banner HTML, deactivate/uninstall (WP-CLI)
SCCM_E2E_URL=… SCCM_WP=/path/to/wp npm run e2e:admin             # 132 checks of the admin screens, incl. consent records export/import in Tools (export → lost → import, again: nothing doubled; last import shown; "imported" mark), incl. "Scan now" with an empty cookie jar (a site cookie set only when missing is found; admin-only cookies not listed) and an extension adding Clarity / Microsoft Ads to every page (not listed, named in the report), incl. the weekly report (on by default, "Send report now" to every recipient, on-request footer, last report shown),, incl. browsers of WordPress users never report (a logged-out staff browser with an admin chat cookie, forged and REST reports; a real visitor still counts), "Scan now" builds pages as a visitor (an admin-only chat cookie is not listed), one email per recipient with the website address, how records are sent (REST blocked: only admin-ajax.php, no console error; REST allowed: /wp-json; per-visit safety net; firewall block learned; "REST API" / "admin-ajax.php only" settings), the Dashboard layout (full width, banner card, attention only when needed), the Compliance menu and flyout, the Help tab, Dashboard charts, banner version (column, filter, versions, Tools), cookies only in the admin's browser (not listed; visitors decide; marked when learning is off), a scan on a host whose cache clears lose transients (WP Engine, Redis, Memcached), readable scan errors, real durations after a browser scan, incl. learning/IP settings, search by IP, consent records, CSV export, settings export/import, "ask again", Subscriber access (403 everywhere), a real browser scan, leaving it mid-way, the daily email, GA4 by ID, spoofed notices
```

`test:wp` and `e2e:admin` reset the cookie list and settings of the site they run on: dev sites only.
Run the suites on **MySQL 8** as well as MariaDB: WP Engine and many hosts use MySQL 8 in strict
mode, which refuses things MariaDB accepts (round 11: an empty records list). The local stack has
both; see tests/e2e/README.md → Windows.

Release check: WordPress.org **Plugin Check** on the files of the zip (`git archive`): only the
`mailto:` Author URI is reported.

## Manual test checklist (staging)

Use a private/incognito window for each scenario and open DevTools → Application → Cookies,
and Network. "Non-essential tags" = anything in Analytics/Functional/Marketing.

### A. First visit
- [ ] A1 Banner appears; Accept and Reject buttons look identical and are side by side.
- [ ] A2 Before any choice: no `_ga*`/marketing cookies, no requests to google-analytics /
      googletagmanager (Strict mode) or only cookieless pings (Advanced mode).
- [ ] A3 Blocked iframes show the placeholder; blocked fonts fall back to system fonts.
- [ ] A4 Reloading without choosing keeps showing the banner (no implied consent).

### B. Accept All (feature 1)
- [ ] B1 Banner closes, tags load without reload, `sccm_consent` cookie written.
- [ ] B2 Consent Log shows a row: choice `accept_all`, all categories, date/time, consent ID.

### C. Reject Non-Essential (feature 2)
- [ ] C1 Banner closes; no non-essential requests or cookies.
- [ ] C2 Consent Log row: choice `reject_all`, categories = necessary only.

### D. Manage Preferences (features 3, 10)
- [ ] D1 Necessary switch on + disabled; all others off (in the banner and in the window).
- [ ] D2 Expanding a category lists its cookies.
- [ ] D0 Default (compact) banner: Allow all, Deny, Customize. Customize opens the window with
      the tabs and Allow selection; Esc/close without choosing shows the banner again.
- [ ] D5 Banner style "Detailed": banner has Consent / Details / About tabs; Consent shows Necessary / Preferences /
      Statistics / Marketing switches; "Allow selection" releases only the ticked ones; the three
      buttons look identical; Banner tab → Button order changes the order (four orders; "Allow
      selection" / "Customize" share a place). No separate "Show details" link (the Details tab
      is the way in).
- [ ] D7 Choose "Allow all", then Banner tab → "Preview the banner": the preview looks like a
      first visit (no category switched on; About says you have not made a choice yet).
- [ ] D8 Button texts stay on one line in every position (bottom/top bar, corners, centre) on
      desktop and phone; in a wide bottom/top bar the buttons of the detailed style sit on the
      right at a natural width.
- [ ] D10 Compact banner at the bottom or top: the three buttons are stacked vertically (right of
      the text on desktop/tablet, under it on phones), all the same width.
- [ ] D9 Theme look does not leak in: on a site whose theme styles buttons (e.g. Elementor
      global buttons) the banner buttons keep the plugin's size, font and colours, also on hover.
- [ ] D6 Details tab: each category opens to providers, each provider to cookie cards (name,
      purpose, maximum storage duration, type). About tab: choice, date and consent ID; Copy works.
- [ ] D3 Enable Analytics only → only analytics tags load; log row `custom` with `analytics`.
- [ ] D4 Tab/Shift+Tab stay inside the modal; Esc closes without saving.

### E. Change / withdraw (feature 4)
- [ ] E0 After updating the plugin on a site with NitroPack/CDN, without purging by hand: a
      private window still shows the banner (no 404 for `…/uploads/sccm-assets/sccm-frontend.<hash>.js`
      in the browser's Network tab), and within a few minutes the page uses the new file name.
- [ ] E1 Floating button, `[sccm_cookie_settings]` and a menu link to `#sccm-preferences`
      all open the cookie settings dialog.
- [ ] E3 Banner tab → cookie settings button: try all five positions. Corners show a round icon;
      bottom centre / left edge / right edge show a "Cookies" tab attached to the edge; no
      horizontal scrolling on mobile.
- [ ] E2 After Accept All, switch Analytics off and save → `_ga*` cookies deleted, page
      reloads, analytics no longer loads, new log row.

### F. Remember & re-ask (feature 6)
- [ ] F1 Reload/other pages → no banner, choice applied.
- [ ] F2 Admin → Tools → "Ask everyone again" → banner shows again on next page view.
- [ ] F5 Settings → "Remember the choice for": pick "Until the browser is closed" → the
      `sccm_consent` cookie is a session cookie; pick 3 months → it expires in about 90 days.
- [ ] F3 Add/approve a new cookie in the registry → banner shows again (if setting on).
- [ ] F4 Set consent period to 1 day, change system clock or edit cookie `t` → banner returns.

### G. Blocking (feature 7)
- [ ] G1 View page source: matching scripts have `type="text/plain" data-sccm-category`.
- [ ] G2 Manually tagged script only runs after its category is granted.
- [ ] G3 GTM/GA4 loaded by ID from settings respect consent.
- [ ] G4 `dataLayer` shows `consent default` (all denied) before any other event, then
      `consent update` after a choice.

### H. Consent records (feature 8)
- [ ] H0 On the staging site (also when it is password-protected): private window → Allow all →
      Consent Records shows the row within seconds. If a yellow notice says the REST API is
      blocked, the record still arrives (admin-ajax fallback). If not: click "Test record saving"
      and read the red notice (the reason the last record was refused).
- [ ] H0b With a plugin that blocks the REST API for visitors (e.g. Admin and Site Enhancements →
      Disable REST API), logged out, browser Network tab open: a choice sends only
      `admin-ajax.php` (200), no `/wp-json/sccm/` request and no console error; the record appears.
      Settings → Consent records → How records are sent says "Right now: admin-ajax.php". With
      the REST API allowed, the choice goes to `/wp-json/sccm/v1/consent` (201).
- [ ] H1 Visitor's Consent ID (About tab) matches the log row.
- [ ] H2 CSV export contains consent ID, choice, categories, date/time, GPC, version, URL.
- [ ] H3 IP shown according to the setting: shortened `203.0.113.***` (default), a 32-character
      code, the full address, or empty. Searching for the visitor's IP address finds the row in
      the first three modes.

- [ ] H4 Tools → Export consent records; delete all records; Tools → Import consent records with the file:
      all come back, marked "imported" in Consent Records; Tools shows "Last import". Import it
      again: "0 added, N were already here". With IP saving set to "not saved", imported IPs are empty.

### I. Scanner (feature 9)
- [ ] I0c Settings → Cookie scan and email alerts → "Send report now": every recipient gets the
      weekly consent report within a minute; the charts show in Gmail and Outlook, on a phone
      and in dark mode; the footer says "Sent on request". The next Monday the scheduled report
      arrives once, with "This report is sent every Monday".
- [ ] I0 Log in, open a plugin settings page that shows a support chat (e.g. NitroPack), log
      out, browse the website in that browser: no new cookie appears in Compliance → Cookies or
      in the next daily email. A private window (a real visitor) still reports unknown cookies.
- [ ] I0b Daily email: each recipient gets their own email; the footer names only that
      recipient; the header shows the website's address; each cookie says how it was found.
- [ ] I1 Add a test script that sets `test_unknown_cookie`; browse the site with two different
      browsers/devices (logged out) → after both, it appears under **Needs review**. A single
      browser, or a logged-in admin, never adds it.
- [ ] I2 Cookies tab → "Scan now": the progress shows step 1 (server) and step 2 (each page in
      your browser). Afterwards cookies set by scripts (e.g. `_ga`, HubSpot) and third-party
      cookies of embedded services (e.g. YouTube, Calendly) are listed in the right category.
      Compare the totals with Cookiebot's report for the same site.
- [ ] I2b After the scan, the Details tab shows each first-party cookie's real duration (compare
      with DevTools → Application → Cookies → Expires), local storage says "No expiry date",
      and `sccm_consent` shows the "Ask again after" period.
- [ ] I3 Settings → Cookie scan and email alerts → add two addresses → "Send me a sample email":
      both receive a readable HTML email (check spam folder and a mail-logging plugin).
- [ ] I4 Approving a cookie needs a category choice; "Ignore all" empties the review list.
- [ ] I5 After updating the plugin, the admin screens look right without clearing any cache
      (assets are versioned by file time).
- [ ] I7 Settings → "Daily check at": pick a time. After a change (approve nothing; run "Scan now"
      on a site where it finds something), the email arrives once at that time, at the site admin
      and every listed address, without links into WordPress. A day without changes sends nothing.
      (To test without waiting: WP Crontrol → run "sccm_daily_event" now.)
- [ ] I9 Cookies → "Scan now" on a website with many pages: "Step 1 of 2 … (x of y)", then
      "Step 2 of 2: opening page x of y" with y = all pages for a small site, 40–80 for a big one;
      the main menu pages and some sub pages of each section are among them. The page must stay
      open until it finishes (one to two minutes).
- [ ] I10 During "Scan now", switch to another browser tab for a minute: the scan keeps counting
      pages. Click another plugin tab (Compliance menu) mid-scan: the browser asks "Leave site?"; after
      leaving, the new screen shows "Cookie scan: continuing where it stopped…" and finishes.
- [ ] I11 Open another plugin's dashboard first (e.g. NitroPack), then "Scan now": cookies of
      that dashboard (`nitropack_preview_mode`, `intercom-device-id-…`) are not listed; the result says "… cookie(s) were only in your own browser … not listed"; they do not
      appear under Needs review either.
- [ ] I11b With a browser extension that adds a tracker (e.g. Microsoft Clarity) to every page,
      "Scan now": its cookies are not listed; the scan report names it under "Not loaded by
      your website". Add it to a page (or GTM) and scan again: now it is listed.
- [ ] I12 On a host with an object cache (WP Engine, Redis, Memcached) "Scan now" finishes and
      shows "Scan finished"; a failed scan names the reason, not only "HTTP 400".
- [ ] I13 A page with only `<link rel="preconnect">` / `dns-prefetch` to another site: the scan
      does not list it under "Other third-party files" and no email is sent for it. A new
      third-party script or stylesheet: the email says "1 new third-party file" at the top (no
      "0 need review / 0 added") and names Compliance → Cookies → Scan report (details).
- [ ] I8 Settings shows "Last email: … handed to your server". "Last email failed" means the host
      cannot send mail: install an SMTP plugin (e.g. WP Mail SMTP).
- [ ] I6 Open the sample email in a mail app in dark mode (Outlook, Gmail app, Apple Mail):
      readable, header not inverted into a light block, the "Review and approve" button has
      its padding.

### M. Admin screens
- [ ] M1 The sidebar item is "Compliance"; hovering it on any admin page shows Dashboard,
      Cookies (with the waiting count), Banner, Settings, Consent Records, Tools and Help; each
      opens its tab and is highlighted while open. Every plugin page is titled "Smart Cookie
      Consent Manager".
- [ ] M2 Help is the last tab: getting started, how it works, every tab, banner version,
      shortcodes, developer code, questions and words; "On this page" jumps to each part. The
      Dashboard and Tools no longer show "How it works" or the developer reference.
- [ ] M3 Dashboard: full width (no gap on the right); it starts with the visitor choices
      (choices per day, hover a bar for the day's numbers; acceptance rate; share), then
      allowed per category, cookies by category, cookie scan and the Cookie banner card (status,
      Consent Mode, GPC, banner version, Preview, Switch off). "Needs your attention" appears
      only when something is to do; a switched-off banner is shown first with "Switch on".
      Readable on a phone-sized window.
- [ ] M6 Cookies tab: the columns (Name, Provider, What it does, Lasts, Added) line up across all
      categories; long names wrap; on a phone each cookie is a block with labels.
- [ ] M5 With "Delete all data on uninstall" on: delete the plugin, install it again. The
      existing Cookie Policy page is linked again (Settings shows it, the Dashboard does not ask
      to create one, "Create the page" never makes a second one). Same after Tools → Reset.
- [ ] M4 Banner version: open the website in a private window, Allow all, open the cookie
      settings → About: note the consent ID and banner version. In Consent Records the record
      shows the same version; the box at the top says when the version started and why. Click
      "Ask all visitors again" in Tools: new records show the next version, older ones "older";
      the version filter and the CSV `banner_version` column agree.

### L. Cookie Policy page (feature 10)
- [ ] L1 On a dark theme the list is readable and uses the theme font; no words split in the
      middle ("Provider", "YouTube").
- [ ] L2 No widget sidebar on the page (Banner → Links → "Hide the sidebar"); with the option
      off the theme sidebar is back.
- [ ] L3 Approve a cookie (or run a scan that adds one) with NitroPack / WP Engine cache on: the
      page shows it after a reload without clearing the cache by hand.

### J. GPC (feature 11)
- [ ] J1 Enable GPC in the browser (Firefox: Settings → Privacy → "Tell websites not to sell
      or share my data"; Brave: on by default; Chrome: GPC extension from
      globalprivacycontrol.org). Check in console: `navigator.globalPrivacyControl === true`.
- [ ] J2 First visit with GPC: non-essential stays blocked; preferences show the
      "GPC signal honoured" notice; log row with choice `gpc` and GPC = yes.
- [ ] J3 With GPC on, clicking Accept All does not enable the categories covered by the GPC
      scope; notice explains why.
- [ ] J4 GPC scope "Advertising only": analytics can still be accepted, marketing cannot.

### K. Compatibility (feature 12)
- [ ] K1 With a page-cache plugin active, two different browsers get the same HTML and each
      sees its own correct state.
- [ ] K2 Language switcher / translation plugin translates banner text.
- [ ] K3 Mobile (375px): banner and modal usable, no horizontal scroll.
- [ ] K4 Export settings on site A → import on site B → same configuration.
- [ ] K5 With Cookiebot (or another consent plugin) still active, the Dashboard warns about it.
      Deactivate it so visitors see one banner.
- [ ] K6 AMP pages (official AMP plugin) show no banner and no rewritten scripts.
