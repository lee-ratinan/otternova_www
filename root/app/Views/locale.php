<?php $this->extend('_layout'); ?>
<?= $this->section('content') ?>
    <div class="page-title dark-background" style="background-image: url(<?= assets_url('img/website/hero-img.webp') ?>);">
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
            <div class="row g-3 g-md-4 justify-content-center locale-grid">
                <?php $i = 0; ?>
                <?php foreach ($supported as $languageCode) : ?>
                    <?php
                    $flag      = ['ja' => 'jp', 'ms' => 'my', 'ko' => 'kr'][$languageCode] ?? substr($languageCode, -2);
                    $label     = $helper[$languageCode];
                    $native    = $label;
                    $english   = '';
                    if (preg_match('/^(.+?)\s*\((.+)\)$/u', $label, $m)) {
                        $native  = $m[1];
                        $english = $m[2];
                    }
                    $isCurrent = ($languageCode === $locale);
                    ?>
                    <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-duration="<?= 600 + ($i++ * 100) ?>">
                        <a class="locale-card<?= $isCurrent ? ' is-current' : '' ?>" href="<?= base_url($languageCode . '/home') ?>" lang="<?= esc($languageCode, 'attr') ?>" hreflang="<?= esc($languageCode, 'attr') ?>"<?= $isCurrent ? ' aria-current="true"' : '' ?>>
                            <i class="locale-flag fi fis fi-<?= strtolower($flag) ?>" aria-hidden="true"></i>
                            <span class="locale-name">
                                <span class="locale-native"><?= esc($native) ?></span>
                                <?php if ($english !== '') : ?>
                                    <span class="locale-english"><?= esc($english) ?></span>
                                <?php endif; ?>
                            </span>
                            <span class="locale-arrow" aria-hidden="true"><i class="bi bi-<?= $isCurrent ? 'check-lg' : 'arrow-right' ?>"></i></span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="locale-soon" data-aos="fade-up" data-aos-duration="1000">
                <div class="locale-soon-icon" aria-hidden="true"><i class="bi bi-translate"></i></div>
                <h2 id="typing-target" class="locale-typing" data-text="More languages coming soon!;近日、対応言語がさらに増えます！;Lebih banyak bahasa segera hadir!;即將支援更多語言！;Lebih banyak pilihan bahasa bakal menyusul!"></h2>
            </div>
        </div>
    </section>
    <script src="<?= assets_url('themes/www/js/typeText.js') ?>"></script>
<?php $this->endSection() ?>
