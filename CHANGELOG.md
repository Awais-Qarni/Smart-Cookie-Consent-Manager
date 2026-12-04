# Changelog

All notable changes are listed here. Format: [Keep a Changelog](https://keepachangelog.com/).

## [1.5.2] - 2026-12-04
### Added
- **Export / import consent records** (Tools, next to Export / import settings), for any case in
  which records would otherwise be lost: moving the website, restoring a backup, replacing it
  with a copy. Records are evidence, so the import:
  - checks every value like a visitor's record and leaves out (and counts) lines that are not valid;
  - skips records already there (same consent ID, time and choice), so nothing is doubled;
  - applies this website's privacy settings: full IP addresses are saved as set, records older
    than the retention period are not imported;
  - stores each record exactly as it was given (same date, choice, categories and page, also
    when the page was on another domain);
  - stores in batches, so large files import in seconds also on hosts with a slow database;
  - keeps a trace for the site owner: Tools lists the last 10 imports (when, who, file, result);
    new action `sccm_records_imported`.
### Improved
- Consent Records: "Delete records older than the retention period now" asks first; delete buttons are red;
  Export CSV is disabled when there is nothing to export; the search box shows its whole hint;
  a link to export / import all records in Tools.
- Export file names say which website they are from (`consent-records-<site>-<date>.csv`,
  `cookie-consent-settings-<site>-<date>.json`); large exports get more time.
- Help, README and docs updated (stale mentions of visitor scanning removed).

## [1.5.1] - 2026-11-25
### Fixed
- Found by the first live scan with 1.5.0: GTranslate was named "Not loaded by your website", because its plugin loads the service from the site's own script (`/wp-content/plugins/gtranslate/js/float.js`), so no page names the service itself. A library service can now name its WordPress plugin; when that plugin is active, the website loads the service.

## [1.5.0] - 2026-11-25
### Changed
- **Only what your website itself loads is listed.** Three times cookies were listed that the
  website never sets: Intercom and Hotjar from other plugins' dashboards, Microsoft Advertising
  (`_uetsid`, `_uetvid`) and Microsoft Clarity (`_clck`) from something in visitors' browsers
  (for example an extension). They all came in the same way: a browser holds much more than the
  website. Now only proof from the website counts:
  - cookies your server sends to a new visitor;
  - cookies your pages write during "Scan now" (pages now see an empty cookie jar there, so a
    script that sets a cookie only when it is missing is found too);
  - the cookies of services that a page or your **Google Tag Manager** container loads (the
    scan now reads the container).
  Cookies that are only in a browser are never listed, not even for review. A service seen in
  your browser but not loaded by your website is named in the scan report under "Not loaded by
  your website", and can be added by hand if your website does use it.
### Removed
- **Visitor scanning** ("Learn from visitors"): visitors' browsers no longer send cookie names,
  the `/sccm/v1/report` endpoint and its settings are gone, and so are the "Seen on" pages
  (1.4.4) and the "Only found in your browser" review items. Stored data is removed on update.

## [1.4.4] - 2026-11-16
### Added
- **Where a cookie was seen.** When visitors' browsers report a cookie, the page they were on
  is now kept (up to 3 pages per cookie) and shown in the change email ("Found in visitors'
  browsers on: /contact/") and in the Cookies tab ("Seen on: …"), so you can check that page.
  Only the path of a page of your own website is stored, never the query string. A cookie
  stays in the browser from page to page, so this is where it was seen, not always the page
  that set it. Shown for cookies reported from now on.

## [1.4.3] - 2026-11-13
### Fixed
- **Weekly report: legend colours in Outlook.** The colour squares under the charts were empty
  boxes with a background, which Outlook does not show. They are now coloured "■" characters.
- **Weekly report, checked in Outlook (dark mode):** no small grey square between the three
  number boxes; in "The last 8 weeks" earlier weeks are gray and the newest blue (Outlook's dark
  mode swapped light and dark blue, so the old weeks stood out); the two footer paragraphs are
  apart again (Outlook ignores spacing on text blocks, a spacer line is used).

## [1.4.2] - 2026-11-13
### Changed
- **Weekly report, easier to read:**
  - Clear font in Outlook: the font is set on every text (Outlook for Windows does not take
    it from the outer table and showed Times New Roman), plus an Outlook-only rule.
  - Changes in colour: ▲ green, ▼ red; an unchanged value says "No change".
  - The three tiles line up: each shows the change and, on its own line, the value before
    ("Last week: 401") instead of one long line that wrapped differently in each tile.
  - When "Allowed all" and "Denied" do not add up to 100%, a line says who the rest are
    (visitors who chose only some categories, browsers that sent a privacy signal).
  - Spacing uses padding and spacer rows instead of margins, which Outlook ignores.

## [1.4.1] - 2026-11-12
### Fixed
- **"Send report now" no longer holds the page.** The report was sent inside the page
  request, so when the mail service did not answer (production: Microsoft Graph, during an
  outage, timed out after 30 seconds) the page loaded for half a minute and the email failed.
  It is now sent in the background, one recipient after the other: the page answers at once,
  the Settings tab shows "Sending … of …" and then the result. A step that a host stops while
  waiting for the mail service is noted as "did not answer in time", and the next recipients
  still get the report. The scheduled Monday report works the same way.
- **No "Class SCCM_Report not found" right after an update.** For a moment after updating,
  a host can run the new Settings page with a cached copy of the old main plugin file. The
  plugin's classes now also load by name when needed, so this cannot stop a page.

## [1.4.0] - 2026-11-12
### Added
- **Weekly consent report.** Every Monday, at the time of the daily check, the recipients of
  the cookie change email get a report of the last 7 days, one email each: a one-sentence
  summary, the number of choices, the share that allowed all and the share that denied
  (each compared with the week before), choices day by day as a chart, how visitors chose,
  what they allowed per category, the last 8 weeks, and the banner status (cookies listed,
  changes, last scan, Consent Mode, privacy signal, banner version). The charts are built from
  tables, so they show in Gmail, Outlook and Apple Mail, also in dark mode and on phones.
- **Send report now** (Settings → Cookie scan and email alerts) sends it at any time; the
  footer then says it was sent on request and when the regular report goes out.
- New setting "Weekly consent report" (on by default). The first report after installing or
  updating goes out on the next Monday. No scheduled report while consent records are off.

## [1.3.6] - 2026-11-10
### Changed
- **One cookie for everything.** The plugin kept two small notes in the browser's session
  storage (`sccm_reported`, `sccm_ajax`). They are now inside the plugin's one cookie,
  `sccm_consent`, under `x`, and kept for one day. Before a choice the cookie holds only these
  notes, which never count as a choice (the banner still shows). `SCCM.getConsent()` returns
  only the choice. Existing choices are unchanged.

## [1.3.5] - 2026-11-10
### Fixed
- **Cookies from the WordPress admin area were added to the cookie list.** Some plugins load
  a support chat or analytics on their own settings pages (for example Intercom on a cache
  plugin's page). Those cookies are saved for the whole website and stay in the browser after
  logging out. When people who use the admin area visited the website logged out, their
  browsers reported those cookies like a visitor's, and a few such browsers were enough to add
  a well-known cookie automatically (seen in production: Intercom, Hotjar and `_gid`, which the
  website itself never sets). Now:
  - a browser that has been used to log in to the website (WordPress leaves a `wp-settings-*`
    cookie in it for a year) never reports cookies, checked in the browser and on the server;
  - the server also reads the login cookie itself, so a logged-in user's report through the
    REST API is ignored too;
  - "Scan now" opens each page as a logged-out visitor, so scripts that load only for
    logged-in users are not counted.
  Remove cookies that were added this way under Compliance → Cookies (Delete).

### Changed
- **Daily email: one email per recipient.** The other recipients' addresses are no longer
  shown; the footer names only the recipient's own address.
- **The email names the website's address** (e.g. `example.com`) next to its name in the
  header and in the footer, so emails from a staging copy and the live site can be told apart.
- **Each cookie in the email says how it was found:** "Found by the cookie scan", "Found in
  visitors' browsers" or "Found only in your browser during Scan now".

## [1.3.4] - 2026-11-03
### Changed
- **No failed request when the REST API is blocked for visitors.** On sites where a plugin
  blocks the REST API for logged-out visitors (for example "Disable REST API" in Admin and Site
  Enhancements), every choice first went to `/wp-json/sccm/v1/consent`, got a 401 (a red error
  in the browser console, which Lighthouse can flag), and was then saved through admin-ajax.php.
  The plugin now checks once an hour, the way a logged-out visitor's request would be checked,
  whether the REST API is blocked, and tells the page to send records and cookie reports
  straight to admin-ajax.php. Sites where the REST API works keep using it, with admin-ajax.php
  as the fallback. If a REST request still gets 401/403/404 (for example from a firewall in
  front of WordPress), the rest of that visit goes straight to admin-ajax.php, and the site
  switches to admin-ajax.php for all visitors.
- New setting: **Settings → Consent records → How records are sent**: Automatic (recommended),
  REST API, or admin-ajax.php only. It shows what Automatic uses right now.
- Consent records, their format and checks are unchanged.

## [1.3.3] - 2026-10-28
### Fixed
- **The banner could disappear after an update on sites with a page cache** (NitroPack,
  Cloudflare, WP Engine and others). The plugin serves its script and stylesheet under file
  names that change with every version, and it deleted the old files right away. Pages cached
  before the update still asked for the old files, got "not found", and showed no banner until
  the cache was cleared by hand. Now old files are kept for 30 days, and the page caches are
  cleared automatically when the plugin's files change, so cached pages keep working and are
  rebuilt with the new files.

## [1.3.2] - 2026-10-28
### Fixed
- **Cookies tab: the cookie list is aligned.** Each category is its own table, and the columns
  were sized by their content, so they did not line up from one category to the next. All
  categories now share the same column widths; long cookie names wrap inside their column. On
  phones each cookie is shown as a block with a label for every value instead of a squeezed table.

## [1.3.1] - 2026-10-28
### Changed
- **Dashboard**: uses the full width of the screen (the plugin screens were limited to 1100
  pixels, which left a gap on the right), and starts with the dashboard itself. The big "Your
  cookie banner is live" box is gone: the banner status (live, Consent Mode, privacy signal,
  banner version, Preview banner, Switch off) is a card next to the others. A switched-off
  banner is still shown first, with "Switch on".
- **"Needs your attention"** appears only when something is to do.

### Fixed
- **No more duplicate Cookie Policy pages.** After deleting the plugin with "delete all data"
  and installing it again (or after Tools → Reset), the plugin asked to create the Cookie Policy
  page again and created a second one. Now the existing page (a published page with
  `[sccm_cookie_policy]`) is found and linked again automatically, on activation and on the
  Dashboard, and "Create the page" links an existing page instead of creating a new one. The
  page is never deleted on uninstall, because you may have edited it or linked it in menus.
- Tools → Reset kept the settings out of the options WordPress loads with every page, which
  cost one extra database query per page view until the next save.

## [1.3.0] - 2026-10-28
### Added
- **Compliance menu with a submenu**: the sidebar item is now called "Compliance" and opens a
  flyout with every tab (Dashboard, Cookies, Banner, Settings, Consent Records, Tools, Help) when
  hovered, like other plugins. Every plugin page is titled "Smart Cookie Consent Manager".
- **Help tab**: a page of its own, last in the row, instead of the "Help: how it works" panel.
  It holds getting started, how it works, every tab and option, the banner version, shortcodes
  and links, code for developers, questions and problems, and a glossary. "How it works" and the
  developer reference moved there from the Dashboard and Tools.
- **New Dashboard with charts**: status (Google Consent Mode, privacy signal, banner version),
  Needs your attention, visitor choices per day for 30 days, acceptance rate and the share of
  each choice, how many allowed each category, cookies by category, and cookie scan facts (pages,
  services, other third-party files, waiting for review, next automatic scan). The charts are
  drawn by the plugin itself: no chart library, nothing loaded from elsewhere.
- **Banner version everywhere you need to match it**: the "Version" column is now "Banner
  version" (with an explanation on hover). Consent Records shows the current banner version, a
  box with every version that has records (when it started, why, how many records), an "older"
  mark on records of an earlier version and a banner version filter. The visitor's About tab
  shows their banner version next to the consent ID, Tools names the current and next version,
  and the CSV column is `banner_version`. New versions are noted with their date and reason.

### Changed
- The daily email no longer leads with "0 need review / 0 added automatically" when the only
  change is a new third-party file: it says "1 new third-party file". It uses the same name as
  the admin screen ("Other third-party files") and says where the full address is (Compliance →
  Cookies → Scan report (details)).
- Speed hints (`<link rel="preconnect">` and `dns-prefetch`) are no longer reported as
  third-party files: they load nothing and set no cookies (an email about `www.google.com` was a
  false alarm).
- Admin texts that named "Cookie Consent →" now say "Compliance →".

### Security
- A consent record can no longer claim a banner version newer than the current one.
- Records, cookie reports and scan reports refuse lists or objects sent in place of single
  values (no PHP warnings).
- Cookie reports from logged-in users are ignored on the server as well as in the browser.
- Settings import: at most 2 MB and 2000 cookie rows.

### Improved
- One shared, prepared WHERE clause for the record list, count and CSV export; the CSV export
  reads in batches by id, so large exports stay fast.

## [1.2.3] - 2026-10-27
### Changed
- **Google Maps is Marketing** (was Preferences). The map sets Google's `NID` cookie, which
  Google also uses for advertising, so embedded maps now wait for Marketing consent (the
  click-to-load placeholder shows until then). The Preferences description no longer mentions
  maps.
- Upgrade (database version 6): existing Google Maps cookies move to Marketing; cookies the
  site owner added or edited by hand stay as they are. Visitors are not asked again (the change
  only blocks more), and page caches are cleared so the banner shows the new category.

## [1.2.2] - 2026-10-27
### Fixed
- **"Scan now" listed cookies that were only in the admin's own browser** (for example
  `nitropack_preview_mode`, `nitropack_webhook_sync` and an Intercom cookie from NitroPack's
  dashboard). The scan opens the pages in the admin's browser, which also holds cookies of admin
  tools, other plugins and extensions. Now a cookie counts as the website's only with proof: a
  scanned page sets it, it appears during the scan, or the server gets it as a new visitor. No
  list of admin cookies is needed, so it works on any website.
- Cookies without that proof are never dropped silently: with "Learn from visitors" on, real
  visitors decide (a cookie the website really sets, even one a script sets only once, is listed
  after the usual number of visitors); with it off, they wait under Needs review, marked "Only
  found in your browser". The scan result says how many there were.
- The scan also notices cookies set with the Cookie Store API (`cookieStore.set`).

### Added
- Intercom's `intercom-device-id-*` cookie in the service library (Preferences, 9 months).

## [1.2.1] - 2026-10-27
### Fixed
- **"Scan now" failed with "The scan could not finish: HTTP 400" on hosts with an object cache**
  (WP Engine, Redis, Memcached). The scan kept its pass in a transient, which lives in the object
  cache on those hosts; when the scan found cookies, the plugin cleared the caches, the object
  cache was emptied and the pass was gone. The scan pass and the scan lock are now kept in the
  database, so no cache clear (by this plugin, the host or another plugin) can break a scan.
- **The plugin no longer empties the object cache** when it clears page caches: WP Engine gets a
  page (Varnish) purge only, W3 Total Cache a page cache flush only.
- **During "Scan now" the page caches are cleared once, at the end** (or at the latest 10 minutes
  after the last step if the scan is left), not every few pages.
- **"Settings saved" / "Scan finished" messages could vanish** on hosts with an object cache;
  they are now kept with the user account until shown.
- **A failed scan says why**: the plugin's own message, or what the reply means (login or page
  expired, blocked by a firewall or security plugin, server error, no answer). No answer, 429,
  502, 503 and 504 replies are tried again twice before the scan gives up.

## [1.2.0] - 2026-10-06
### Added
- **"Learn from visitors" is adjustable** (Settings → Cookie scan and email alerts): how many
  different visitors must report a cookie before it is listed (default 2, 1–50) and within how
  many days (default 14, 1–90). Raise the visitors on busy websites, the days on quiet ones.
- **IP address: new option "Save the full IP address"** (Settings → Consent records), next to
  shortened (default), one-way code and not saved. The settings explain that a full IP is
  personal data under the GDPR.
- **Search Consent Records by IP address**: the search box takes a consent ID or an IP address
  and finds the visitor's records whether they were saved full, shortened or as a one-way code.
  A shortened record (203.0.113.***) is found by any address of the same network.
- **Scans adapt to the size of the website** (was: at most 10 pages for "Scan now", 15 for
  scheduled scans). Up to 40 pages: everything is scanned. Bigger websites get more pages the
  bigger they are (100 pages → 55, 300 → 72, at most 80). Order: every main page (home, Cookie
  Policy, top-level menu items and pages), one item of each content type, then sub pages and
  sub-sub pages from every section in turn. Filters `sccm_scan_budget` and `sccm_scan_urls`.
- **Scans never run into time limits**: the server part works in steps of about 20 seconds
  ("Scan now" one request per step, scheduled scans continue in the background), and "Scan now"
  opens three pages at a time in the browser (60 pages ≈ 1¾ minutes).
- **Daily change email at a time you choose** (Settings → "Daily check at", default 9:00 site
  time): once a day the plugin checks whether anything changed in the last 24 hours (cookies
  added to the banner, cookies waiting for review, new third-party services) and sends one email
  only then; no changes, no email. Scheduled scans run one hour earlier so the email includes
  them. Before, the daily job ran at a random time and was easy to miss.
- Emails go to the **site admin and the listed addresses** ("Also send to the site admin", on by
  default). Before, listing addresses dropped the admin.
- The email has **no links or buttons into the WordPress admin** (some recipients may not have an
  account); it says in words where things are changed.
- **Delivery status**: Settings shows when the last email was handed to the server and to whom,
  or why it failed (e.g. the host cannot send mail; use an SMTP plugin). Unsent changes are kept
  for the next day.
- Third-party resources are reported once, not again after every scan.
- **Button order: four choices.** Allow all · Deny · Allow selection (**new default**), Deny ·
  Allow all · Allow selection, and the earlier two with "Allow selection" in the middle. In the
  compact banner "Customize" takes the place of "Allow selection". On update, a saved "Allow all
  first" becomes Allow all · Deny · Allow selection and "Deny first" becomes Deny · Allow all ·
  Allow selection, so the compact banner looks exactly as before.
- **Page caches are cleared automatically** when you save settings or the cookie list changes
  (approve, edit, delete, or a scan adding a known cookie): WP Engine, NitroPack, WP Rocket,
  LiteSpeed Cache, W3 Total Cache, WP Super Cache, WP Fastest Cache, SiteGround, Breeze and
  Hummingbird. The Cookie Policy page and the banner's cookie list update without clearing the
  cache by hand. Visitors can never trigger a stream of purges (at most one every 5 minutes).
- **Cookie Policy page without sidebar** (Banner → Links → "Hide the sidebar on the Cookie
  Policy page", on by default; also sets the no-sidebar layout in Astra, GeneratePress and
  OceanWP). The page gets the body class `sccm-policy-page`.
- **Warning when another consent plugin is active** (Cookiebot, Complianz, CookieYes, Borlabs,
  Real Cookie Banner, iubenda, Cookie Notice, Termly…): two banners would conflict.
- Translation template `languages/smart-cookie-consent-manager.pot`.

### Fixed (consent records)
- **The Consent Records list stayed empty on MySQL 8 (WP Engine)** although records were saved:
  the list query compared the date column with an empty value when no date filter was set,
  which MySQL in strict mode refuses ("Incorrect DATETIME value"); MariaDB accepts it, so local
  tests passed. Unset filters now use real values (every date, every ID).
- "Test record saving" is no longer stopped by the per-IP limit meant for visitors.
- **Consent records were not saved on some sites** (reported on a WP Engine staging site): the
  banner sent the record without the browser's credentials, so password-protected sites (staging
  behind a login prompt) refused it, and the address could point to another domain or http/https
  when a page was cached elsewhere. Now the record is sent with same-origin credentials to a
  same-site address; if the REST API still does not answer (blocked by a security plugin or
  firewall), it is saved through admin-ajax.php instead. The Consent Records tab says when the
  REST API is blocked, and an empty list explains how to test.
- **Why a record was not saved is now shown**: the Consent Records tab shows the reason of the
  last refused record (database error, unreadable data, rate limit) and a database read error.
  New button **Test record saving** checks the database and the visitors' route
  (admin-ajax.php) and removes its test records. A missing records table is recreated
  automatically. If a firewall changes the data the browser sends, the record is still saved
  (the browser also sends plain form fields).

### Fixed (admin)
- "Provider name for your own cookies" (Banner tab) is now used: the site's own cookies showed
  "This website" in the banner details and on the Cookie Policy page whatever you entered.
- The **Help** button sits in the top right corner of the plugin header.
- Removed the "Add rule" button from the scan report's "Other third-party files" (it did not
  work); add blocking rules under Settings → Blocking and Google → Your own blocking rules.
- Fold-out settings panels keep the same padding on the right as on the left.

### Fixed (scan)
- **"Scan now" no longer stops when you switch tabs or leave the page.** In another browser tab
  it runs at full speed (its timers run in a Web Worker, which browsers do not slow down in
  background tabs). Leaving the page asks first; if you leave anyway, what was found so far is
  kept, the server part finishes in the background (WP-Cron), and the browser part continues
  the next time any Cookie Consent screen is opened. Two tabs never scan at the same time.

### Changed
- **Cookie durations are the real ones of your site.** Scans read how long each cookie is
  actually kept: the `Set-Cookie` header (server scan) and the expiry a script gives a cookie
  (browser scan), and show that instead of the typical value from the library (e.g. a Google
  Analytics cookie set to 13 months shows 13 months, not 2 years). Durations you typed in, and
  cookies you added by hand, are never overwritten. Third-party cookies (set on other domains)
  cannot be read by a website and keep the provider's typical value.
- The plugin's own consent cookie shows its real duration from "Ask again after" (e.g. 6 months,
  or Session) instead of always "1 year".
- Local storage no longer says "Persistent" but "No expiry date (stays until cleared)": local
  storage has no expiry date, and "Persistent" read like a retention period. Existing lists are
  updated (database version 5).
- Tools → Developer reference explains the two JavaScript helpers (`SCCM.hasConsent()` and the
  `sccm:consent` event) instead of listing them without a description.
- **Shortened IP addresses show the hidden part as `***`** (203.0.113.***,
  2001:db8:85a3:****:…) instead of `0`, which looked like a real address. Existing records
  are converted on update (database version 4).

### Security
- **Fake cookie reports can no longer change the cookie list or re-show the banner**: a cookie
  name of a known service reported by an anonymous browser was added at once and asked every
  visitor again. Known cookies from visitor reports now also need two different visitors, and
  additions from visitor reports never ask everyone again (scans and the admin still do).
- Values are shortened by characters, not bytes (URL, browser name, provider…): a value cut in
  the middle of an accented letter or emoji made MySQL refuse the whole consent record.
- **Consent records CSV export is safe to open in Excel**: values that visitors send (page URL,
  browser) can no longer start with a formula (`=`, `+`, `-`, `@`), which spreadsheet programs
  would run (CSV injection).
- **Admin messages are no longer read from the URL**: a crafted link could show a made-up
  message ("…visit this site") inside the plugin screens. Messages are now kept on the server
  for the current user.
- Every admin action checks the capability and its own nonce in the handler itself.
- All database queries are fully prepared, including table names (`%i`); the consent-record
  filters use one fixed statement instead of SQL assembled at runtime.
- The banner and About texts sent to the browser are always limited to links and emphasis,
  whatever their source (saved setting, translation file, `sccm_texts` filter).

### Changed
- **Scans respect the PHP time limit of the host** (often 30 s): shorter steps and page timeouts
  that fit, so a slow host can never stop a scan with a fatal error (tested: 43 pages, 2 s extra
  per page, 30 s limit).
- Google Analytics loaded by ID uses Google's own snippet (no separate script tag); Strict mode
  still waits for consent, Advanced mode loads at once.
- Requires WordPress 6.2 or later (for prepared table names).
- WordPress.org Plugin Check: no findings on the release files except the `mailto:` author link
  (WordPress.org would require a web address there).
- Removed an unused stylesheet rule and the empty `languages/.gitkeep`; shorter readme summary.
- **Compact banner at the top or bottom: the three buttons are stacked vertically**, all the
  same width, on the right of the text (under it on phones).
- Plugin author link: `mailto:reachoutawais@gmail.com`. Version 1.2.0.

### Fixed
- **Cookie Policy page did not follow the theme**: it forced the banner's dark text colour,
  which was unreadable on dark themes. It now uses the theme's fonts, colours and table look;
  only cookie names may break across lines (no more "Provide r", "YouTub e").
- **Banner looked different on some themes**: theme styles for buttons, links and paragraphs
  (e.g. Elementor global buttons, hover colours) leaked into the banner, and the plugin's own
  reset dropped the buttons' bold weight. The banner now lives in `<div id="sccm-app">` and its
  styles are scoped to it, so it looks the same on every site. If you wrote custom CSS for the
  banner, start its selectors with `#sccm-app` (e.g. `#sccm-app .sccm-btn`) or use the CSS
  variables (`.sccm-root { --sccm-radius: 0; }`).
- **Button texts wrapped** ("Allow / selection") in narrow boxes: texts stay on one line; when
  three buttons do not fit side by side they stack, all equally wide.
- **Detailed banner in a bottom/top bar** had buttons a third of the bar wide: they now sit on
  the right at a natural, equal width. The compact bar's buttons are equal width and centred.
- **Banner preview showed your own earlier choice** (switches on, About tab "Allowed all
  cookies"): the preview now looks exactly like a first visit, and so does its Customize window.
- Removed the "Show details" link under the switches: the Details tab already does that.
- **Alert email looked broken in dark mode** (Outlook, Gmail app): the dark header became a light
  block and the button lost its padding. New light design that survives colour inversion, real
  dark-mode colours where supported, and a button that keeps its padding in Outlook.
- AMP pages and more page-builder editors (Fusion, Breakdance, Flatsome UX Builder, SiteOrigin,
  Zion, Cornerstone, OptimizePress, Pagelayer) are left alone.
- Custom CSS help listed old class names; it now names `#sccm-banner`, `#sccm-prefs`,
  `.sccm-btn`, `.sccm-policy` and the CSS variables.

### Changed
- **New default banner style "Compact"**: title, text, policy links and three buttons
  (**Allow all**, **Deny**, **Customize**). Customize opens the full Consent / Details / About
  window with the category switches and **Allow selection**; closing it without choosing brings
  the banner back. The tabbed banner is still available under Banner → **Banner style →
  Detailed**. Allow all and Deny always look the same.
- **More services recognised**: PHP session (`PHPSESSID`), NitroPack, GTranslate (including the
  `googtrans` language cookie when it is really set), Tidio, LiveChat, Klaviyo, Snapchat Pixel,
  Reddit Pixel and WPML. A cookie can now have its own category inside a service (e.g.
  GTranslate's auto-switch key is Preferences while the widget itself is Necessary).
- **Scan covers more pages**: the pages in your menus are scanned first (that is where contact
  forms, booking widgets and maps usually are); "Scan now" opens up to 10 pages in your browser.
- The Cookies tab shows what the browser part of the last scan did (pages opened, names seen),
  or a warning when it could not run, so a short list can be explained.
- The Help button sits next to the page title.
- **Admin simplified: 9 tabs became 6** (Dashboard, Cookies, Banner, Settings, Consent Records,
  Tools). The Dashboard shows whether the banner is live, a plain "Needs your attention" to-do
  list, three key numbers and a how-it-works strip. Old tab links keep working.
- New **Help** button on every admin page: how it works, and every tab, button and option
  explained in plain language.
- **Categories renamed** to Cookiebot's names: Necessary, Preferences, Statistics, Marketing
  (keys and Google Consent Mode mapping are unchanged; custom names you saved are kept).
- **New consent dialog modelled on Cookiebot**: three tabs (**Consent**, **Details**, **About**)
  and three equal buttons (**Allow all**, **Allow selection**, **Deny**). Consent shows a switch
  per category across the full width (2 × 2 in corner boxes and on phones). Details is an
  accordion per category → per provider → a card per cookie (name, purpose, maximum storage
  duration, type). About explains cookies and shows the visitor's choice, date and consent ID
  (with Copy). The same dialog opens again from the cookie settings button.
- **Button order** setting: Allow all first (default) or Deny first. All buttons always look the
  same.
- **Consent expiry is your choice**: presets (until the browser closes, 1 week, 1/3/6/12/13
  months) or any number of days up to 395 (browsers do not keep a cookie longer).
- Cookie settings button has two more positions, **bottom centre** and **left/right edge**,
  shown as a slim tab with the word "Cookies" attached to the screen edge (corners keep a round
  icon). The consent ID is also in the `dataLayer` event and `SCCM.getConsentId()`.
- **"Scan now" also scans in your browser**: the pages open in a hidden frame in the admin's own
  browser with everything allowed, so cookies set by scripts (Google Analytics, HubSpot, chat
  widgets…) and third-party cookies of embedded services (YouTube, Calendly, Meta, LinkedIn…)
  are found, like Cookiebot's crawler. The service library now knows those third-party cookies
  and Calendly, Stripe, Elementor and WooCommerce order attribution.
- "Remember the choice for": the number of days only appears for "Another number of days".
- Scanner alert email redesigned (HTML, clear sections, one button, plain-text version) and
  can go to **several recipients**; "Send me a sample email" button.
- Cookie list is shown **grouped by category**; unknown cookies wait in a "Needs review" inbox
  where a category must be chosen before Approve; "Ignore all" button.

### Fixed
- **Logged-in and private windows showed different banners**: page-cache/CDN plugins (e.g.
  NitroPack) and some hosts serve plugin files from their own cache and ignore the `?ver=`
  number, so logged-out visitors kept an old script. Front-end and admin CSS/JS are now served
  from copies with the content hash in the file name (`wp-content/uploads/sccm-assets/`), so
  every update gets a new address. Turn off with the `sccm_versioned_asset_files` filter.
- **Admin screens looked broken / Help and expiry did nothing after updating**: the plugin's CSS
  and JS kept the same version number, so browsers and hosts (e.g. WP Engine) served the old
  cached files. Every asset is now versioned by its file time.
- **Scan found only 2–3 cookies** (e.g. `__cf_bm`, `sccm_consent`): it only read the server's
  `Set-Cookie` headers. Cookies set by JavaScript and third-party cookies are now found by the
  browser scan (above).
- **Cookie list was far too long** (e.g. 36 entries, 6 auto-active). Causes and fixes:
  WordPress login cookies (only logged-in users have them) are no longer listed; visitor
  browsers no longer report local storage; logged-in users never report; an unknown cookie is
  listed only after at least two different visitors reported it; a flood limit of 50 waiting
  items; a detected service lists only the cookies it always sets (GA4: `_ga`, `_ga_*`;
  `_gid`/`_gat*` belong to Universal Analytics and conditional ones like `_fbc` are listed only
  when really seen). Upgrading removes the old unreviewed noise and re-scans.
- A scan that finds new known cookies now asks visitors again at most once, and not at all on
  the very first scan.

### Performance
- Settings are autoloaded (one fewer database query per page view).
- The admin menu no longer loads the whole cookie table on every admin page.
- Stylesheet no longer blocks the first paint (the banner waits for it, so nothing flashes
  unstyled); wildcard matching is cached; the cookie clean-up and the idle-time reporter do
  less work; "Scan now" is limited to 6 pages and shorter timeouts so it cannot hit the PHP
  time limit. The cookie details are only built when a visitor opens the Details tab.
  See `docs/PERFORMANCE.md`.

## [0.1.0] - 2026-09-28
### Added
- Cookie banner with Accept All / Reject Non-Essential / Manage Preferences (bar, box or
  centred layouts), equal button styling, accessible preferences window.
- Four categories (Necessary, Functional, Analytics, Tracking / Advertising) with editable
  labels and descriptions.
- Blocking until consent: server-side rewriting of scripts, iframes and stylesheet/preconnect
  links; manual tagging; iframe placeholders; ordered release without page reload.
- Google Consent Mode v2 (Strict / Advanced / Off), optional GTM and GA4 loading by ID.
- Global Privacy Control support with scope setting and visitor notice.
- Consent records with consent ID, CSV export, filters, retention and IP anonymisation/hashing.
- Cookie registry with wildcards, library of 29 known services, pending review workflow.
- Cookie scanner: visitor-side detection + scheduled/manual page scan + daily email digest.
- `[sccm_cookie_policy]` and `[sccm_cookie_settings]` shortcodes, one-click policy page.
- Re-ask on cookie list change, expiry, manual version bump, optional grace period after reject.
- Settings export/import for reuse on other websites; multisite-aware install/uninstall.
- Developer hooks and JS API (`window.SCCM`, `sccm:consent` event, `dataLayer` event).
- Docs for humans and AI agents; PHP unit tests and Playwright end-to-end tests.
