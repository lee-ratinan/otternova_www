# OtterNova WWW — Maintenance Manual

This is the public marketing website for OtterNova (`https://www.otternova.com/`): home, solutions, pricing,
about us, contact, notify-me, legal pages, and the help center, in eight languages. It is a small
CodeIgniter 4 application with **no database**. Everything dynamic (form tokens, form submissions, legal
documents, the visitor tracker) comes from the OtterNova API; all images, CSS and JS come from a separate
assets host.

---

## 1. Repository layout

```
otternova_www/
├── docs/                    ← this manual
├── staff images.key         ← Keynote source for team photos (git-ignored, local only)
└── root/                    ← the CodeIgniter project (run every command from here)
    ├── app/
    │   ├── Config/          ← framework config + App.php (locales), Routes.php, Filters.php,
    │   │                      Services.php (helpRepository), PlanLimits.php, Hostnames.php
    │   ├── Controllers/     ← Home.php (all marketing pages + forms), Help.php (help center)
    │   ├── Filters/         ← LocaleGuard.php (404 for an unsupported /{locale}/ segment)
    │   ├── Helpers/         ← html_helper.php (formatting, assets_url), list_helper.php (languages,
    │   │                      countries, currencies, typefaces) — both autoloaded
    │   ├── Language/<locale>/ ← every visible string, one folder per locale
    │   ├── Libraries/       ← HelpRepository.php (finds Markdown pages), HelpRenderer.php (Markdown → HTML)
    │   └── Views/           ← _layout.php wraps every page; docs/ holds the fallback legal Markdown
    ├── content/help/        ← help center articles (Markdown), see content/help/README.md
    ├── public/              ← web root: index.php, .htaccess, robots.txt
    ├── tests/               ← PHPUnit tests (git-ignored! see §8)
    ├── writable/            ← cache, logs, session, uploads (must be writable by the web server)
    ├── env                  ← template for .env
    └── composer.json
```

There is no `Models/` code and no migrations; `app/Config/Database.php` is unused.

---

## 2. Requirements

| Item | Version / note |
|---|---|
| PHP | `^8.4` (composer.json). Extensions: `intl`, `mbstring`, `json`, `curl` |
| Composer packages | `codeigniter4/framework ^4.7`, `league/commonmark ^2.7` (help center), `giggsey/libphonenumber-for-php ^9.0` |
| Web server | Apache with `mod_rewrite` (uses `public/.htaccess`), or any server whose document root is `root/public` |
| Outbound HTTPS | The server must reach the OtterNova API (`LINK_INTERNAL_API`, contact-form URLs) |

The document root **must** be `root/public`, never `root/`, or `.env` and the source would be exposed.

---

## 3. Local setup

```bash
cd root
composer install
cp env .env          # then fill in the keys in §4
php spark serve      # http://localhost:8080
```

Set `CI_ENVIRONMENT = development` locally to get the debug toolbar and full error pages.

---

## 4. Environment variables (`root/.env`)

`.env` is git-ignored. Every server needs its own copy.

| Key | Used for | Where |
|---|---|---|
| `CI_ENVIRONMENT` | `production` on live servers (shows `Views/errors/html/production.php` instead of stack traces) | framework |
| `app.baseURL` | Site URL with trailing slash; default in `App.php` is `https://www.otternova.com/` | `base_url()` everywhere |
| `logger.threshold` | Log level (e.g. `4` in production = errors and above) | `writable/logs/` |
| `LINK_ASSETS` | Base URL of the assets host (images, vendor CSS/JS, `themes/www/...`) | `assets_url()` |
| `LINK_API` | Public API base; serves `js/tracker.js` | `_cookieConsent.php` |
| `LINK_INTERNAL_API` | API base (trailing slash) for `v1/notify-me-token`, `v1/notify-me`, `v1/legal/document` | `Home.php` |
| `CONTACT_FORM_TOKEN_URL` | Full URL that issues a contact-form token | `Home::contact` |
| `CONTACT_FORM_SUBMISSION_URL` | Full URL that accepts the contact form (`POST /v1/contact`) | `Home::submitContactForm` |
| `LINK_CLIENT`, `LINK_MART` | Footer links to the client app and marketplace | `_layout.php` |
| `LINK_WWW`, `LINK_ADMIN`, `CONTACT_FORM_EMAIL`, `NO_REPLY_EMAIL` | Present in `.env` but not read by this code base today | — |
| `OTTER_EMAIL` | Contact email shown in header, footer, contact page | views |
| `OTTER_LINKEDIN`, `OTTER_INSTAGRAM`, `OTTER_FACEBOOK`, `OTTER_TWITTER` | Social links (empty = hidden) | `listOtterSocialMedia()` |
| `FESTIVE_LOGO` | Name of a seasonal logo; shows `LINK_ASSETS/img/festive-logos/<name>.webp`. Empty = normal logo | `_layout.php` |
| `HELP_EDIT_URL` | Optional. Base for "Edit this page" links in the help center | `Help::show` |
| `planLimits.aiCreditWindowDays` | Optional. Overrides the AI-allowance window shown on the pricing page (default 60); keep it equal to the API's | `Config\PlanLimits` |

Rarely changed, but when you add a new key: document it here and in `root/env`.

---

## 5. How a request is served

1. `public/.htaccess` strips trailing slashes and rewrites to `index.php`.
2. `app/Config/Routes.php` defines every page twice: once bare (`/pricing`) and once under
   `{locale}` (`/th/pricing`). The `{locale}` group runs the `localeGuard` filter, which 404s any first
   segment not in `App::$supportedLocales`.
3. With no locale in the URL, CodeIgniter negotiates the language from `Accept-Language`
   (`App::$negotiateLocale = true`), defaulting to `en-US`.
4. Each controller method passes `locale`, `css` (fonts from `listTypefaces()`), and `slug` to its view.
   The view does `$this->extend('_layout')`. `_layout.php` uses `slug` to pick `Meta.page-title.<slug>`,
   `Meta.description.<slug>` and `Meta.keywords.<slug>` and to highlight the nav item.
5. Unknown URLs go to `Home::show404`, which re-detects the locale and renders `_404.php`
   (POST requests get a JSON 404).

### External dependencies per page

| Page | Calls the API? | If the API is down |
|---|---|---|
| Contact (`/contact`) | GET token on page load, POST on submit | Form shows; submission fails with `Contact.form.error` |
| Notify me (`/notify-me`) | GET token on page load, POST on submit | Same, with `NotifyMe.error` |
| Terms / Privacy | GET `v1/legal/document` | Current version falls back to `Views/docs/generic-*.md`; older versions (`/v/<label>`) 404 |
| All pages | `tracker.js` only after the visitor clicks *Agree* on the cookie bar | No tracking; page still works |

Form submissions forward the visitor IP in `X-Forwarded-For`. **The API only trusts that header from the
IPs in its `PROXY_IPS`**, so when this site moves to a new server or IP, update `PROXY_IPS` on the API or
rate-limiting will treat all visitors as one.

---

## 6. Common maintenance tasks

### 6.1 Change text on a page
Edit `app/Language/<locale>/<File>.php`. **Change the same key in all eight locales**
(`en-US`, `id`, `ja`, `ko`, `ms`, `th`, `zh-SG`, `zh-TW`). A missing key renders the key name itself on the page.

### 6.2 Add a new page
1. Controller method in `Home.php` passing `locale`, `css`, `slug`.
2. View in `app/Views/<name>.php` starting with `$this->extend('_layout')` and a `content` section.
3. Two routes in `Routes.php`: one bare, one inside the `{locale}` group.
4. `Meta.page-title.<slug>`, `Meta.description.<slug>`, `Meta.keywords.<slug>` in every locale's `Meta.php`.
5. Nav or footer link in `_layout.php` if needed.
6. Entry in `$main_pages` of `Home::siteMap()` (the sitemap is generated for every language).
7. A feature test in `tests/feature/`.

### 6.3 Pricing
All in `Home::pricing()`:
- `$pricing` — prices per country (`[monthly, yearly]`). **Only `TH` is shown**: the method forces
  `$countryCode = 'TH'`. To re-enable global (`ZZ`) pricing, restore the commented block.
- `$plans` — plans in display order, icon, `recommended` flag. Each plan needs `plans.<slug>` in every
  `Language/<locale>/Pricing.php`.
- Plan limits table reads `app/Config/PlanLimits.php`. **This file is a verbatim copy of the API's
  `otternova_api/root/app/Config/PlanLimits.php`** — when limits change in the API, copy the file here too,
  or the website will advertise the wrong limits. Check with:

  ```bash
  diff ../otternova_api/root/app/Config/PlanLimits.php root/app/Config/PlanLimits.php
  ```

  After copying, if the API added or removed a limit constant:
  1. Add/remove its row in `$limits['keys']` in `Home::pricing()` (constant => Bootstrap icon; the order
     there is the row order in the table). A constant left out of `keys` is simply not shown.
  2. Add/remove `features.<constant value>` in **every** `Language/<locale>/Pricing.php`.
  3. Run `vendor/bin/phpunit tests/feature/PricingPageTest.php` — it fails when any limit has no label in
     any locale.

  Rows today: stores, employees, products, services, variants, webpages, web languages, images per
  product/service, images per webpage, AI text attempts, AI image attempts, private session booking,
  session registration, promotion. Cells show the number, a ✓ for `true`, and ⊘ for `0`/`false`.
- The AI allowances (`ai_credit_*`) are **not monthly**: they count over a rolling window of
  `PlanLimits::$aiCreditWindowDays` (60) days. Their labels contain `{0}`, which the view fills with that
  number, so changing the window in the config (or `planLimits.aiCreditWindowDays` in `.env`) updates the
  label in every language. Keep the `{0}` when editing those labels.

### 6.4 Team members (About us)
Edit `teamMembers` in `Home::aboutUs()`. Images are on the assets host under `img/person/`
(source photos in `staff images.key`). Add/remove the matching `team.members.<slug>` block in every
`AboutUs.php`.

### 6.5 Help center
Articles are Markdown files in `root/content/help/<locale>/<section>/<page>.md`. Full writing rules are in
[`root/content/help/README.md`](../root/content/help/README.md). Key points:
- `en-US` decides which pages exist; other locales translate under the same file names. Untranslated pages
  show English with a notice.
- File and folder names: lowercase, digits, single hyphens. Never translate names.
- Front matter: `title`, `description`, `order`, `updated`, `source_rev` (translations: the en-US commit
  they were made from — use it to spot stale translations with `git log <source_rev>.. -- <en-US file>`).
- Wiki links `[[section/page]]` to missing pages render as plain text and log a warning — check
  `writable/logs/` after adding or renaming pages.
- No deploy step: new files are live as soon as they are on the server.

Today only `th/getting-started` is translated; everything else falls back to English.

### 6.6 Legal documents
Terms and Privacy are served from the API. The Markdown copies in `app/Views/docs/` are **emergency
fallbacks only** (en-US and th). When a new version is published in the API, refresh these copies so a
fallback is not badly out of date.

### 6.7 Festive logo
Upload `img/festive-logos/<name>.webp` to the assets host, then set `FESTIVE_LOGO=<name>` in `.env`.
Clear it to go back to the normal logo. No code change or deploy needed.

### 6.8 Beta bar and notify-me
The bar at the top (`Meta.beta-bar.*`) links to `/notify-me` and hides for 30 days via the
`beta_bar_closed` cookie. Notify-me sign-ups are sent with `purpose = '2027-launch'`, which must exist in the
API's `Config\NotifyMe::$purposes`. Change the purpose there and in `Home::submitNotifyMe()` together.
When sign-ups open, remove the bar block from `_layout.php` and the `/notify-me` routes/sitemap entry.

### 6.9 Sitemap
`/sitemap.xml` is built by `Home::siteMap()` from a hard-coded list with hard-coded `lastmod` dates.
Update the date of a page when its content changes meaningfully.

### 6.10 Add a language
1. Add the code to `App::$supportedLocales` and to `listSupportedLanguages()` in `list_helper.php`.
2. Copy `app/Language/en-US/` to `app/Language/<code>/` and translate.
3. Add fonts: `listTypefaces()` in `list_helper.php` and the Google Fonts `<link>` in `_layout.php`
   (also `startingFonts()` in the other apps, per the note in the helper).
4. Check the flag mapping in `_layout.php` (`['ja' => 'jp', 'ms' => 'my', 'ko' => 'kr']`).
5. Add date formatting in `formatDate()` if the language needs it.

### 6.11 Cookies used by the site
| Cookie | Set by | Purpose | Lifetime |
|---|---|---|---|
| `cookie_consent` | cookie bar | `agree` / `decline` — tracker loads only on `agree` | 1 year |
| `theme` | theme toggle | light / dark | 365 days |
| `beta_bar_closed` | beta bar ✕ | hide the bar | 30 days |

If you add a cookie, update this table and the privacy policy in the API.

---

## 7. Framework upgrades

```bash
cd root
composer update
```

After a CodeIgniter release, read its upgrade notes and compare `app/Config/*` with
`vendor/codeigniter4/framework/app/Config/*`; merge new options by hand (the project customises
`App.php`, `Routes.php`, `Filters.php`, `Services.php`, `Autoload.php`). `php builds release|development`
switches the framework between the stable and development branches — leave it on `release`.

PHP 8.4+ is required; watch the PHP end-of-life dates listed in `root/README.md`.

---

## 8. Tests

Tests live in `root/tests/` (unit: `HelpRepositoryTest`, feature: one file per page/behaviour, e.g.
`PricingPageTest` for the limits table).

> ⚠️ `root/.gitignore` contains `tests/`, so **the tests are not committed** and exist only on the machine
> that wrote them. Remove that line (keep `/tests/coverage*`) if the tests should be shared.

Run only the test for what you changed (project rule — do not run the whole suite unless asked):

```bash
cd root
vendor/bin/phpunit tests/feature/HelpPagesTest.php
```

Filter to one test with `--filter testName`. Tests that change env vars (`FestiveLogoTest`) restore them in
`tearDown()` — follow that pattern.

---

## 9. Deployment

There is no deploy script or CI in this repository. A release is:

1. Merge to `main`.
2. On the server: pull, then `composer install --no-dev --optimize-autoloader` in `root/`.
3. Make sure `root/.env` has `CI_ENVIRONMENT = production` and all keys from §4.
4. Make `root/writable/` writable by the web server user.
5. Smoke-check: `/`, `/th/home`, `/pricing`, `/help`, `/contact` (token loaded — form not showing the
   reload message), `/terms-of-service`, `/sitemap.xml`, and an unknown URL for the 404 page.

Static assets are **not** deployed from here; they live on the `LINK_ASSETS` host (`themes/www/css/main.css`,
`themes/www/js/main.js`, `vendor/…`, `img/…`). Front-end JS such as the form handler
(`assets/vendor/php-email-form/validate.js`) expects the form endpoints to answer the plain text `OK` on success.

---

## 10. Troubleshooting

| Symptom | Likely cause | Check |
|---|---|---|
| "Please reload the page" / form error on Contact or Notify me | API unreachable, or token URL wrong | `writable/logs/` for `Form token not issued` or `Form not sent to the API` |
| "Too many" errors for everyone | API sees this server's IP for all visitors | API `PROXY_IPS` includes this server |
| Legal page looks old | API down, fallback copy shown | Log `Legal document not loaded`; refresh `Views/docs/*.md` |
| Text shows as `Meta.page-title.xyz` | Missing language key in that locale | `app/Language/<locale>/` |
| `/xx/home` gives 404 | `xx` not in `supportedLocales` | `app/Config/App.php` |
| No styles / images | `LINK_ASSETS` wrong or assets host down | `.env`, browser network tab |
| Help link shows as plain text | Wiki link target missing | Log `Help: wiki link to a missing page` |
| Stack trace visible to visitors | `CI_ENVIRONMENT` not `production` | `.env` |

Logs: `root/writable/logs/log-YYYY-MM-DD.log`. Old log files are not rotated automatically — clear them
periodically.

---

## 11. Known loose ends

- `Home::index()` keeps a commented-out "under construction" gate (`LIVE` env, `?dv=1`); `underConstruction.php`
  is still present but unrouted.
- Pricing is hard-wired to Thailand; the `nova` plan is commented out.
- `PlanLimits.php` is a manual copy of the API's file (see §6.3).
- Tests are git-ignored (see §8).
- `Hostnames.php` and most of `list_helper.php` (countries, timezones, subdivisions, currencies) are shared
  with the other OtterNova apps and largely unused here; keep them in sync with those apps rather than editing
  them in isolation.
