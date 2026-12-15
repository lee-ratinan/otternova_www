<?php $this->extend('_layout'); ?>
<?= $this->section('content') ?>
    <div class="page-title dark-background" style="background-image: url(<?= assets_url('img/website/hero-img-' . $locale . '.webp') ?>);">
        <div class="container position-relative"  data-aos="fade-left" data-aos-duration="800">
            <h1><?= lang('Meta.page-title.' . $slug) ?></h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="<?= base_url($locale . '/home') ?>"><?= lang('Meta.page-title.home') ?></a></li>
                    <li class="current"><?= lang('Meta.page-title.' . $slug) ?></li>
                </ol>
            </nav>
        </div>
    </div>
    <section class="section light-background locale-v2">
        <div class="container">
            <?php
            // Global first, then each region from splitCountryListByRegion()
            $groups = ['global' => ['GLOBAL']] + splitCountryListByRegion();
            // "Coming soon" lines, typed one after another (locale => text)
            $soon = [
                'en-US' => 'More languages coming soon!',
                'tl'    => 'Marami pang wika ang paparating!',
                'vi'    => 'Sắp có thêm nhiều ngôn ngữ!',
                'es'    => '¡Pronto habrá más idiomas!',
            ];
            // Every piece of text shown in another locale, so only those glyphs of its font are loaded
            $texts       = [];
            $countryText = ''; // country names are set in Oswald first (see localeNavFontSubset())
            foreach ($countries as $country) {
                $countryText .= $country['name'];
                if (null !== $country['lang']) {
                    $texts[$country['lang']] = ($texts[$country['lang']] ?? '') . $country['name'];
                }
                foreach ($country['languages'] as $code => $name) {
                    $texts[$code] = ($texts[$code] ?? '') . $name;
                }
            }
            foreach ($soon as $code => $text) {
                $texts[$code] = ($texts[$code] ?? '') . $text;
            }
            $fontSubset = localeNavFontSubset($locale, $texts, '.locale-country', $countryText);
            ?>
            <?php if (null !== $fontSubset['url']) : ?>
                <link href="<?= esc($fontSubset['url'], 'attr') ?>" rel="stylesheet">
            <?php endif; ?>
            <style><?= $fontSubset['css'] ?></style>
            <div class="locale-regions" data-aos="fade-up" data-aos-duration="600">
                <?php foreach ($groups as $region => $codes) : ?>
                    <h2 class="locale-region"><?= lang('Meta.region.' . $region) ?></h2>
                    <ul class="locale-list">
                        <?php foreach ($codes as $countryCode) : ?>
                            <?php if (!isset($countries[$countryCode])) continue; ?>
                            <?php $country = $countries[$countryCode]; ?>
                            <li class="locale-row">
                                <span class="locale-country"<?= null !== $country['lang'] ? ' lang="' . $country['lang'] . '"' : '' ?>>
                                    <?php if (null === $country['flag']) : ?>
                                        <i class="locale-flag locale-globe bi bi-globe" aria-hidden="true"></i>
                                    <?php else : ?>
                                        <i class="locale-flag fi fis fi-<?= $country['flag'] ?>" aria-hidden="true"></i>
                                    <?php endif; ?>
                                    <?= esc($country['name']) ?>
                                </span>
                                <span class="locale-langs">
                                    <?php foreach ($country['languages'] as $code => $name) : ?>
                                        <?php $isCurrent = ($code === $locale); ?>
                                        <a class="locale-lang<?= $isCurrent ? ' is-current' : '' ?>" href="<?= base_url($code . '/home') ?>" lang="<?= esc($code, 'attr') ?>" hreflang="<?= esc($code, 'attr') ?>"<?= $isCurrent ? ' aria-current="true"' : '' ?>><?= esc($name) ?></a>
                                    <?php endforeach; ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </div>
            <p class="locale-soon"><i class="bi bi-translate" aria-hidden="true"></i> <span class="visually-hidden"><?= lang('Meta.more-languages-soon') ?></span><span id="typing-target" class="locale-typing" aria-hidden="true" data-text="<?= esc(implode(';', $soon), 'attr') ?>" data-lang="<?= esc(implode(';', array_keys($soon)), 'attr') ?>"></span></p>
        </div>
    </section>
    <script src="<?= assets_url('themes/www/js/typeText.js') ?>"></script>
<?php $this->endSection() ?>
