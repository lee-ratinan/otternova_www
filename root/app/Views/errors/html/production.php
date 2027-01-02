<?php
// The exception handler includes this file directly, so no controller passes in the locale or fonts,
// and the error may have happened before the helpers were loaded
helper(['html', 'list']);
$locale = service('request')->getLocale();
$css    = listTypefaces($locale);
$title  = lang('Meta.errors-message.whoops', [], $locale);
?>
<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?= $title ?> | OtterNova</title>
    <meta name="robots" content="noindex">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <!-- Favicons -->
    <link href="<?= assets_url('img/logo/logo.webp') ?>" rel="icon">
    <link href="<?= assets_url('img/logo/logo.webp') ?>" rel="apple-touch-icon">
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
    <!-- CSS -->
    <link href="<?= assets_url('vendor/bootstrap5.3.8/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= assets_url('themes/www/css/main.css') ?>" rel="stylesheet">
    <style>
        :root {<?php foreach ($css as $key => $values) : ?><?= $key . ': ' . $values ?>;<?php endforeach; ?>}
    </style>
    <!-- =======================================================
    * Template Name: Passion
    * Template URL: https://bootstrapmade.com/passion-bootstrap-template/
    * Updated: Jul 21 2025 with Bootstrap v5.3.7
    * Author: BootstrapMade.com
    * License: https://bootstrapmade.com/license/
    ======================================================== -->
    <script <?= csp_script_nonce() ?>>
        function applySystemTheme(e) {
            const isDark = e.matches;
            document.documentElement.setAttribute('data-theme', isDark ? 'dark' : 'light');
        }
        const colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');
        applySystemTheme(colorSchemeQuery);
        colorSchemeQuery.addEventListener('change', applySystemTheme);
    </script>
    <style>
        body, .container, .section {
            background-color: #111111 !important;
        }
        .under-construction-img {
            max-height: 60vh;
            mask-image: linear-gradient(to right, transparent, black 20%, black 80%, transparent);
        }
    </style>
</head>
<body class="index-page">
<div class="container">
    <section class="section text-center align-items-center justify-content-center mt-5 p-5">
        <img src="<?= assets_url('img/website/not-found.webp')?>" alt="<?= $title ?>" class="img-fluid under-construction-img" />
        <h1 class="pt-5 text-danger display-1"><?= $title ?></h1>
        <h2 class="text-danger">
            <?= lang('Meta.errors-message.weHitASnag', [], $locale) ?>
        </h2>
    </section>
</div>
</body>
</html>