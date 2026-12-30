<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <?php
    // A page may set its own title and description (help articles do); otherwise they come from Meta.<key>.<slug>
    $metaTitle       = isset($pageTitle) ? esc($pageTitle) : lang('Meta.page-title.' . $slug);
    $metaDescription = isset($pageDescription) ? esc($pageDescription) : lang('Meta.description.' . $slug);
    $languages = listSupportedLanguages();
    // Current path without the leading locale segment, so switching language keeps the user on the same page.
    // A page may name its own path ($canonicalPath) when several addresses show the same content (/pricing/TH).
    $segments  = service('uri')->getSegments();
    $hasLocale = !empty($segments) && array_key_exists($segments[0], $languages);
    if ($hasLocale) {
        array_shift($segments);
    }
    $url_part = $canonicalPath ?? (!empty($segments) ? implode('/', $segments) : ($uri ?? $slug));
    // One address per page and language: /th/ and /th/home are the same page, as are / and /home
    // A page that exists in one language only (a blog post) names its one address itself, and has no translations to link
    $hasTranslations = !isset($canonicalUrl);
    $canonicalUrl  ??= base_url(($hasLocale ? $locale . '/' : '') . $url_part);
    ?>
    <title><?= $metaTitle ?> | <?= lang('Meta.site-title') ?></title>
    <meta name="description" content="<?= $metaDescription ?>">
    <meta name="keywords" content="<?= esc(lang('Meta.keywords.' . $slug)) ?>">
    <meta name="author" content="OtterNova Team">
    <meta name="robots" content="<?= esc($robots ?? 'index, follow') ?>">
    <meta property="og:title" content="<?= $metaTitle ?> | <?= lang('Meta.site-title') ?>">
    <meta property="og:description" content="<?= $metaDescription ?>">
    <?php /* JPEG, not WebP: some link previews (older Facebook, LinkedIn, chat apps) do not read WebP */ ?>
    <meta property="og:image" content="<?= esc(assets_url('img/otternova-greeting.jpg')) ?>">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="1024">
    <meta property="og:image:alt" content="<?= esc(lang('Meta.site-title')) ?>">
    <meta property="og:url" content="<?= esc($canonicalUrl) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= esc(lang('Meta.site-title')) ?>">
    <meta property="og:locale" content="<?= esc(['en-US' => 'en_US', 'id' => 'id_ID', 'ja' => 'ja_JP', 'ko' => 'ko_KR', 'ms' => 'ms_MY', 'th' => 'th_TH', 'zh-TW' => 'zh_TW', 'zh-SG' => 'zh_SG'][$locale] ?? 'en_US') ?>">
    <meta name="twitter:card" content="summary"><?php /* the image is square; the large card crops to 2:1 */ ?>
    <link href="<?= assets_url() ?>" rel="preconnect">
    <!-- Favicons -->
    <link href="<?= assets_url('img/logo.webp') ?>" rel="icon">
    <link href="<?= assets_url('img/logo.webp') ?>" rel="apple-touch-icon">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <?php if ('th' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=Sarabun:ital,wght@0,400;0,700;1,400;1,700&family=Noto+Sans+Thai:wdth,wght@87.5,400..700&display=swap" rel="stylesheet">
    <?php elseif ('ja' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c:wght@400;700&family=Noto+Serif+JP:wght@400..700&display=swap" rel="stylesheet">
    <?php elseif ('ko' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=Chiron+GoRound+TC:wght@400..700&family=Noto+Serif+KR:wght@400..700&display=swap" rel="stylesheet">
    <?php elseif ('zh-TW' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=Chiron+GoRound+TC:wght@400..700&family=Noto+Serif+TC:wght@400..700&display=swap" rel="stylesheet">
    <?php elseif ('zh-SG' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@400..700&family=Noto+Serif+SC:wght@400..700&display=swap" rel="stylesheet">
    <?php else: ?>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <?php endif; ?>
    <!-- Vendor CSS Files -->
    <link href="<?= assets_url('vendor/bootstrap5.3.8/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= assets_url('vendor/bootstrap-icons1.13.1/bootstrap-icons.css') ?>" rel="stylesheet">
    <link href="<?= assets_url('vendor/glightbox/css/glightbox.min.css') ?>" rel="stylesheet">
    <link href="<?= assets_url('vendor/swiper11.2.10/swiper-bundle.min.css') ?>" rel="stylesheet">
    <link href="<?= assets_url('vendor/aos/aos.css') ?>" rel="stylesheet">
    <link href="<?= assets_url('vendor/flag-icons/css/flag-icons.min.css') ?>" rel="stylesheet">
    <!-- Main CSS File -->
    <link href="<?= assets_url('themes/www/css/main.css') ?>" rel="stylesheet">
    <style>
        :root {<?php foreach ($css as $key => $values) : ?><?= $key . ': ' . $values ?>;<?php endforeach; ?>}
        .mobile-nav-toggle { background: none; border: 0; padding: 0; }
        .skip-link { position: absolute; left: 1rem; top: -100px; z-index: 100001; padding: .5rem 1rem; background: var(--surface-color, #fff); color: var(--default-color, #000); }
        .skip-link:focus { top: 1rem; }
    </style>
    <!-- Link Languages -->
    <?php if ($hasTranslations): ?>
    <?php foreach ($languages as $key => $value): ?>
        <link rel="alternate" hreflang="<?= esc($key) ?>" href="<?= esc(base_url($key . '/' . $url_part)) ?>">
    <?php endforeach; ?>
    <link rel="alternate" hreflang="x-default" href="<?= esc(base_url($url_part)) ?>">
    <?php endif; ?>
    <link rel="canonical" href="<?= esc($canonicalUrl) ?>">
    <!-- =======================================================
    * Template Name: Passion
    * Template URL: https://bootstrapmade.com/passion-bootstrap-template/
    * Updated: Jul 21 2025 with Bootstrap v5.3.7
    * Author: BootstrapMade.com
    * License: https://bootstrapmade.com/license/
    ======================================================== -->
    <script <?= csp_script_nonce() ?>>
        (function () {
            const COOKIE_NAME = 'theme';
            const COOKIE_DAYS = 365;
            const root = document.documentElement;
            const media = window.matchMedia('(prefers-color-scheme: dark)');
            const ICONS = {
                light: '<i class="bi bi-brightness-high ms-0" aria-hidden="true"></i>',
                dark: '<i class="bi bi-moon ms-0" aria-hidden="true"></i>',
            };
            function getCookie(name) {
                const match = document.cookie.split('; ').find((row) => row.startsWith(name + '='));
                return match ? decodeURIComponent(match.split('=')[1]) : null;
            }
            function setCookie(name, value, days) {
                const maxAge = days * 24 * 60 * 60;
                document.cookie = `${name}=${encodeURIComponent(value)}; max-age=${maxAge}; path=/; SameSite=Lax`;
            }
            function getSavedTheme() {
                const saved = getCookie(COOKIE_NAME);
                return saved === 'dark' || saved === 'light' ? saved : null;
            }
            function applyTheme(theme) {
                root.setAttribute('data-theme', theme);
                const button = document.getElementById('theme-toggle');
                if (button) {button.innerHTML = ICONS[theme];}
            }
            function getCurrentTheme() {
                return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            }
            // Called by the button: toggles the mode and stores the choice in the cookie
            function toggleTheme(event) {
                event.preventDefault(); // the button is a link (styled as one in the menu): stay where we are
                const next = getCurrentTheme() === 'dark' ? 'light' : 'dark';
                applyTheme(next);
                setCookie(COOKIE_NAME, next, COOKIE_DAYS);
            }
            function initTheme() {
                // Cookie wins; otherwise follow the browser's preference
                applyTheme(getSavedTheme() || (media.matches ? 'dark' : 'light'));
                const button = document.getElementById('theme-toggle');
                if (button) {
                    button.addEventListener('click', toggleTheme);
                    button.addEventListener('keydown', (e) => { if (e.key === ' ') { toggleTheme(e); } });
                }
                // Follow live OS/browser changes only while the user hasn't chosen manually
                media.addEventListener('change', (e) => {
                    if (!getSavedTheme()) {
                        applyTheme(e.matches ? 'dark' : 'light');
                    }
                });
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initTheme);
            } else {
                initTheme();
            }
        })();
    </script>
</head>
<body class="index-page lang-<?= strtolower($locale) ?>">
<a class="skip-link" href="#main-content"><?= lang('Meta.skip-to-content') ?></a>
<header id="header" class="header fixed-top">
    <?php /* <div class="topbar d-flex align-items-center dark-background">
        <div class="container d-flex justify-content-center justify-content-md-between">
            <div class="contact-info d-flex align-items-center">
                <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:<?= getenv('OTTER_EMAIL') ?>"><?= getenv('OTTER_EMAIL') ?></a></i>
            </div>
            <div class="social-links d-none d-md-flex align-items-center">
                < ?php
                $social = listOtterSocialMedia();
                foreach ($social as $key => $value) {
                    if (!empty($value)) {
                        echo '<a href="' . $value . '" class="' . $key . '"><i class="bi bi-' . $key . '"></i></a>';
                    }
                }
                ? >
                <a id="theme-toggle" aria-label="< ?= lang('Meta.toggle-mode') ? >" href="#"></a>
            </div>
        </div>
    </div><!-- End Top Bar --> */ ?>
    <?php $social = listOtterSocialMedia(); ?>
    <?php if (service('request')->getCookie('beta_bar_closed') === null): ?>
        <div id="beta-bar" class="beta-bar">
            <a href="<?= base_url($locale . '/notify-me') ?>"><?= lang('Meta.beta-bar.text') ?> <i class="bi bi-arrow-right"></i></a>
            <button type="button" id="beta-bar-close" aria-label="<?= lang('Meta.beta-bar.close') ?>" title="<?= lang('Meta.beta-bar.close') ?>"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
        </div>
        <script <?= csp_script_nonce() ?>>
            // Closed for 30 days
            document.getElementById('beta-bar-close').addEventListener('click', function () {
                document.cookie = 'beta_bar_closed=1; max-age=' + 30 * 24 * 60 * 60 + '; path=/; SameSite=Lax';
                document.getElementById('beta-bar').remove();
            });
        </script>
    <?php endif; ?>
    <div class="branding d-flex align-items-center">
        <div class="container position-relative d-flex align-items-center justify-content-between">
            <a href="<?= base_url($locale . '/home') ?>" class="logo d-flex align-items-center">
                <img src="<?= assets_url('img/logo') ?>" alt="<?= esc(lang('Meta.site-title')) ?>">
                <span class="sitename"><img src="<?= assets_url('img/otternova-text-logo-white.webp') ?>" alt="<?= esc(lang('Meta.site-title')) ?>" width="2000" height="400"></span>
            </a>
            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="<?= base_url($locale . '/home') ?>" <?= ('home' == $slug ? 'class="active"' : '') ?>><?= lang('Meta.page-title.home') ?></a></li>
                    <li><a href="<?= base_url($locale . '/solutions') ?>" <?= ('solutions' == $slug ? 'class="active"' : '') ?>><?= lang('Meta.page-title.solutions') ?></a></li>
                    <li><a href="<?= base_url($locale . '/pricing') ?>" <?= ('pricing' == $slug ? 'class="active"' : '') ?>><?= lang('Meta.page-title.pricing') ?></a></li>
                    <li><a href="<?= base_url($locale . '/about-us') ?>" <?= ('about-us' == $slug ? 'class="active"' : '') ?>><?= lang('Meta.page-title.about-us') ?></a></li>
                    <li><a href="<?= base_url($locale . '/help') ?>" <?= ('help' == $slug ? 'class="active"' : '') ?>><?= lang('Meta.page-title.help') ?></a></li>
                    <li><a href="<?= base_url($locale . '/contact') ?>" <?= ('contact' == $slug ? 'class="active"' : '') ?>><?= lang('Meta.page-title.contact') ?></a></li>
                    <li><a href="<?= base_url($locale . '/blog') ?>" <?= ('blog' == $slug ? 'class="active"' : '') ?>><?= lang('Meta.page-title.blog') ?></a></li>
                    <li class="dropdown"><a href="<?= base_url($locale . '/locale') ?>"><span><?= lang('Meta.change-language') ?></span> <i class="bi bi-translate toggle-dropdown"></i></a>
                        <ul class="lang-menu">
                            <?php foreach (listLanguagesByCountry(true) as $country): ?>
                                <li class="lang-menu-row">
                                    <span class="lang-menu-country">
                                        <?php if (null === $country['flag']): ?>
                                            <i class="bi bi-globe" aria-hidden="true"></i>
                                        <?php else: ?>
                                            <span class="fi fi-<?= $country['flag'] ?>" aria-hidden="true"></span>
                                        <?php endif; ?>
                                        <?= esc($country['name']) ?>
                                    </span>
                                    <span class="lang-menu-langs">
                                        <?php foreach (array_chunk($country['languages'], 2, true) as $pair): ?>
                                            <span class="lang-menu-pair">
                                                <?php foreach ($pair as $code => $name): ?>
                                                    <a href="<?= base_url($code . '/' . $url_part) ?>" lang="<?= $code ?>" hreflang="<?= $code ?>"<?= $code === $locale ? ' class="is-current" aria-current="true"' : '' ?>><?= esc($name) ?></a>
                                                <?php endforeach; ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                            <li><a href="<?= base_url($locale . '/locale') ?>"><?= lang('Meta.page-title.locale') ?></a></li>
                        </ul>
                    </li>
                    <li><a href="#" id="theme-toggle" class="ms-0" role="button" aria-label="<?= lang('Meta.toggle-mode') ?>" title="<?= lang('Meta.mode') ?>"></a></li>
                </ul>
                <button type="button" class="mobile-nav-toggle d-xl-none bi bi-list" aria-label="<?= esc(lang('Meta.open-menu')) ?>" aria-controls="navmenu" aria-expanded="false"></button>
            </nav>
        </div>
    </div>
</header>
<main class="main" id="main-content" tabindex="-1">
    <?= $this->renderSection('content') ?>
</main>
<footer id="footer" class="footer position-relative dark-background">
    <div class="container footer-top">
        <div class="row gy-4">
            <div class="col-lg-5 col-md-12 footer-about">
                <a href="<?= base_url($locale . '/home') ?>" class="logo d-flex align-items-center">
                    <span class="sitename"><?= lang('Meta.site-title') ?></span>
                </a>
                <p><?= lang('Meta.site-footer-description') ?></p>
                <div class="social-links d-flex mt-4">
                    <?php
                    foreach ($social as $key => $value) {
                        if (!empty($value)) {
                            echo '<a href="' . esc($value) . '" class="' . $key . '" aria-label="' . esc(lang('Contact.social-media.' . $key)) . '"><i class="bi bi-' . $key . '" aria-hidden="true"></i></a>';
                        }
                    }
                    ?>
                </div>
            </div>
            <div class="col-lg-2 col-6 footer-links">
                <h2><?= lang('Meta.useful-links') ?></h2>
                <ul>
                    <li><a href="<?= base_url($locale . '/home') ?>"><?= lang('Meta.page-title.home') ?></a></li>
                    <li><a href="<?= base_url($locale . '/solutions') ?>"><?= lang('Meta.page-title.solutions') ?></a></li>
                    <li><a href="<?= base_url($locale . '/pricing') ?>"><?= lang('Meta.page-title.pricing') ?></a></li>
                    <li><a href="<?= base_url($locale . '/about-us') ?>"><?= lang('Meta.page-title.about-us') ?></a></li>
                    <li><a href="<?= base_url($locale . '/contact') ?>"><?= lang('Meta.page-title.contact') ?></a></li>
                    <li><a href="<?= base_url($locale . '/help') ?>"><?= lang('Meta.page-title.help') ?></a></li>
                    <li><a href="<?= base_url($locale . '/blog') ?>"><?= lang('Meta.page-title.blog') ?></a></li>
                    <li><a href="<?= base_url($locale . '/locale') ?>"><?= lang('Meta.change-language') ?></a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6 footer-links">
                <h2><?= lang('Meta.links.other-links') ?></h2>
                <ul>
                    <li><a href="<?= esc(getenv('LINK_CLIENT')) ?>"><?= lang('Meta.links.client') ?></a></li>
                    <li><a href="<?= esc(getenv('LINK_MART')) ?>"><?= lang('Meta.links.marketplace') ?></a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
                <h2><?= lang('Meta.page-title.contact') ?></h2>
                <p><i class="bi bi-envelope" aria-hidden="true"></i> <span><a href="mailto:<?= esc(getenv('OTTER_EMAIL')) ?>"><?= esc(getenv('OTTER_EMAIL')) ?></a></span></p>
            </div>
        </div>
    </div>
    <div class="container copyright text-center mt-4">
        <p>
            <span>Copyright © 2025-<?= date('Y') ?></span> <strong class="px-1 sitename"><?= lang('Meta.site-title') ?></strong> <span>All Rights Reserved</span> |
            <a href="<?= base_url($locale . '/terms-of-service') ?>"><?= lang('Meta.page-title.terms-of-service') ?></a> | <a href="<?= base_url($locale . '/privacy-policy') ?>"><?= lang('Meta.page-title.privacy-policy') ?></a>
        </p>
        <p class="small">OtterNova plans to register as a sole proprietor with <abbr title="Department of Business Development Ministry of Commerce">DBD</abbr>, Thailand in early 2027.</p>
        <p class="small">OtterNova มีการวางแผนไว้ว่าจะจดทะเบียนพาณิชย์กับกรมพัฒนาธุรกิจการค้า ช่วงต้นปี 2570</p>
    </div>
</footer>
<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center" aria-label="<?= esc(lang('Meta.scroll-top')) ?>"><i class="bi bi-arrow-up-short" aria-hidden="true"></i></a>
<!-- Preloader -->
<div id="preloader" aria-hidden="true">
    <div></div>
    <div></div>
    <div></div>
    <div></div>
</div>
<!-- Vendor JS Files -->
<script src="<?= assets_url('vendor/bootstrap5.3.8/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= assets_url('vendor/glightbox/js/glightbox.min.js') ?>"></script>
<script src="<?= assets_url('vendor/purecounter1.5.0/purecounter_vanilla.js') ?>"></script>
<script src="<?= assets_url('vendor/aos/aos.js') ?>"></script>
<script src="<?= assets_url('vendor/swiper11.2.10/swiper-bundle.min.js') ?>"></script>
<script src="<?= assets_url('vendor/imagesloaded/imagesloaded.pkgd.min.js') ?>"></script>
<script src="<?= assets_url('vendor/isotope-layout3.0.6/isotope.pkgd.min.js') ?>"></script>
<script <?= csp_script_nonce() ?>>
    // Honour reduced-motion settings: no scroll animations then
    AOS.init({duration: 600, easing: "ease-in-out", once: true, disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches});
    // Tell screen readers whether the mobile menu is open (main.js toggles the body class)
    document.querySelector('.mobile-nav-toggle')?.addEventListener('click', function () {
        setTimeout(() => this.setAttribute('aria-expanded', document.body.classList.contains('mobile-nav-active') ? 'true' : 'false'));
    });
</script>
<!-- Main JS File -->
<script src="<?= assets_url('themes/www/js/main.js') ?>"></script>
<!-- Cookie notice, and the visitor tracker once agreed to -->
<?= $this->include('_cookieConsent') ?>
</body>
</html>