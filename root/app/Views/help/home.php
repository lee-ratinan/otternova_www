<?php
/**
 * Help center home: every section with its first articles; see App\Controllers\Help::index()
 * @var string      $locale
 * @var list<array> $nav sections from App\Libraries\HelpRepository::navigation()
 */
use App\Controllers\Help;

$this->extend('_layout');
?>
<?= $this->section('content') ?>
    <div class="page-title dark-background" style="background-image: url(<?= assets_url('img/website/hero-img-' . $locale . '.webp') ?>);">
        <div class="container position-relative">
            <h1><?= lang('Help.title') ?></h1>
            <p><?= lang('Help.intro') ?></p>
        </div>
    </div>
    <section id="help-home" class="section">
        <div class="container" data-aos="fade-up">
            <?php if ($nav === []): ?>
                <p class="text-muted"><?= lang('Help.empty') ?></p>
            <?php endif ?>
            <div class="row g-4">
                <?php foreach ($nav as $section): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h2 class="h5 card-title">
                                    <a href="<?= esc(Help::url($locale, $section['slug']), 'attr') ?>"><?= esc($section['title']) ?></a>
                                </h2>
                                <?php if ($section['description'] !== ''): ?>
                                    <p class="card-text text-muted small"><?= esc($section['description']) ?></p>
                                <?php endif ?>
                                <ul class="list-unstyled mb-0">
                                    <?php foreach (array_slice($section['pages'], 0, 5) as $page): ?>
                                        <li class="mb-1">
                                            <i class="bi bi-file-earmark-text me-1"></i>
                                            <a href="<?= esc(Help::url($locale, $section['slug'], $page['slug']), 'attr') ?>"><?= esc($page['title']) ?></a>
                                        </li>
                                    <?php endforeach ?>
                                </ul>
                            </div>
                            <?php if (count($section['pages']) > 5): ?>
                                <div class="card-footer bg-transparent border-0">
                                    <a href="<?= esc(Help::url($locale, $section['slug']), 'attr') ?>"><?= lang('Help.view-all') ?> &rarr;</a>
                                </div>
                            <?php endif ?>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </section>
<?php $this->endSection() ?>
