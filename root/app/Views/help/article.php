<?php
/**
 * A help section's page or one help article; see App\Controllers\Help::show()
 * @var string      $locale
 * @var list<array> $nav          sections from App\Libraries\HelpRepository::navigation()
 * @var string      $section
 * @var string|null $page         null on a section's page
 * @var string      $pageTitle
 * @var string      $sectionTitle
 * @var list<array> $sectionPages the section's articles, on a section's page
 * @var array|null  $doc          from App\Libraries\HelpRepository::find(); null for a section with no _index.md
 * @var string      $html         the rendered Markdown
 * @var list<array> $toc          id, text, level of the level 2 and 3 headings
 * @var array|null  $prev         url, title
 * @var array|null  $next         url, title
 * @var string|null $editUrl
 */
use App\Controllers\Help;

$this->extend('_layout');
$updated = $doc['meta']['updated'] ?? null;
$sidebar = static function () use ($nav, $locale, $section, $page): void { ?>
    <nav aria-label="<?= esc(lang('Help.menu'), 'attr') ?>" class="help-nav">
        <?php foreach ($nav as $s): ?>
            <?php $open = $s['slug'] === $section; ?>
            <details class="mb-2" <?= $open ? 'open' : '' ?>>
                <summary class="fw-semibold"><?= esc($s['title']) ?></summary>
                <ul class="list-unstyled ms-3 mt-1">
                    <li><a href="<?= esc(Help::url($locale, $s['slug']), 'attr') ?>" class="<?= $open && $page === null ? 'fw-bold' : '' ?>" <?= $open && $page === null ? 'aria-current="page"' : '' ?>><?= esc($s['title']) ?></a></li>
                    <?php foreach ($s['pages'] as $p): ?>
                        <?php $current = $open && $p['slug'] === $page; ?>
                        <li><a href="<?= esc(Help::url($locale, $s['slug'], $p['slug']), 'attr') ?>" class="<?= $current ? 'fw-bold' : '' ?>" <?= $current ? 'aria-current="page"' : '' ?>><?= esc($p['title']) ?></a></li>
                    <?php endforeach ?>
                </ul>
            </details>
        <?php endforeach ?>
    </nav>
<?php };
?>
<?= $this->section('content') ?>
    <style>
        .help-article h2, .help-article h3, .help-article h4 { scroll-margin-top: 110px; margin-top: 2rem; }
        .help-article .heading-anchor { margin-left: .4rem; opacity: 0; text-decoration: none; font-weight: normal; }
        .help-article :is(h2, h3, h4):hover .heading-anchor, .help-article .heading-anchor:focus { opacity: .6; }
        .help-article img { max-width: 100%; height: auto; border-radius: .5rem; }
        .help-article table { width: 100%; margin-bottom: 1rem; border-collapse: collapse; }
        .help-article th, .help-article td { border: 1px solid var(--bs-border-color); padding: .4rem .6rem; }
        .help-article blockquote:not(.callout) { border-left: 4px solid var(--bs-border-color); padding-left: 1rem; color: var(--bs-secondary-color); }
        .help-article .callout > :last-child { margin-bottom: 0; }
        .help-nav summary { cursor: pointer; }
        .help-sticky { position: sticky; top: 110px; }
    </style>
    <div class="page-title dark-background" style="background-image: url(<?= assets_url('img/website/hero-img-' . $locale . '.webp') ?>);">
        <div class="container position-relative">
            <h1><?= esc($pageTitle) ?></h1>
        </div>
    </div>
    <section id="help-article" class="section">
        <div class="container">
            <div class="row g-4">
                <aside class="col-lg-3">
                    <details class="d-lg-none mb-3 border rounded p-2">
                        <summary class="fw-semibold"><?= lang('Help.menu') ?></summary>
                        <div class="mt-2"><?php $sidebar() ?></div>
                    </details>
                    <div class="d-none d-lg-block help-sticky"><?php $sidebar() ?></div>
                </aside>
                <div class="col-lg-9 col-xl-7">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb small">
                            <li class="breadcrumb-item"><a href="<?= esc(Help::url($locale), 'attr') ?>"><?= lang('Help.title') ?></a></li>
                            <?php if ($page !== null): ?>
                                <li class="breadcrumb-item"><a href="<?= esc(Help::url($locale, $section), 'attr') ?>"><?= esc($sectionTitle) ?></a></li>
                            <?php endif ?>
                            <li class="breadcrumb-item active" aria-current="page"><?= esc($pageTitle) ?></li>
                        </ol>
                    </nav>
                    <?php if ($doc !== null && $doc['fallback']): ?>
                        <div class="alert alert-info small" role="status" data-help-fallback="<?= esc($doc['locale'], 'attr') ?>">
                            <i class="bi bi-translate me-1"></i><?= lang('Help.not-translated') ?>
                        </div>
                    <?php endif ?>
                    <?php if ($updated !== null): ?>
                        <p class="text-muted small"><?= lang('Help.updated', [esc(formatDate($updated, $locale))]) ?></p>
                    <?php endif ?>
                    <?php if ($toc !== []): ?>
                        <details class="d-xl-none mb-3 border rounded p-2">
                            <summary class="fw-semibold"><?= lang('Help.on-this-page') ?></summary>
                            <ul class="list-unstyled mt-2 mb-0">
                                <?php foreach ($toc as $item): ?>
                                    <li class="<?= $item['level'] === 3 ? 'ms-3' : '' ?>"><a href="#<?= esc($item['id'], 'attr') ?>"><?= esc($item['text']) ?></a></li>
                                <?php endforeach ?>
                            </ul>
                        </details>
                    <?php endif ?>
                    <article class="help-article" <?= $doc !== null ? 'lang="' . esc($doc['locale'], 'attr') . '"' : '' ?>>
                        <?= $html ?>
                    </article>
                    <?php if ($sectionPages !== []): ?>
                        <h2 class="h5 mt-4"><?= lang('Help.in-this-section') ?></h2>
                        <div class="list-group mb-4">
                            <?php foreach ($sectionPages as $p): ?>
                                <a class="list-group-item list-group-item-action" href="<?= esc(Help::url($locale, $section, $p['slug']), 'attr') ?>">
                                    <div class="fw-semibold"><?= esc($p['title']) ?></div>
                                    <?php if ($p['description'] !== ''): ?>
                                        <div class="small text-muted"><?= esc($p['description']) ?></div>
                                    <?php endif ?>
                                </a>
                            <?php endforeach ?>
                        </div>
                    <?php endif ?>
                    <?php if ($prev !== null || $next !== null): ?>
                        <nav class="d-flex justify-content-between gap-3 border-top pt-3 mt-5" aria-label="<?= esc(lang('Help.previous') . ' / ' . lang('Help.next'), 'attr') ?>">
                            <div><?php if ($prev !== null): ?>
                                <div class="small text-muted"><?= lang('Help.previous') ?></div>
                                <a href="<?= esc($prev['url'], 'attr') ?>" rel="prev">&larr; <?= esc($prev['title']) ?></a>
                            <?php endif ?></div>
                            <div class="text-end"><?php if ($next !== null): ?>
                                <div class="small text-muted"><?= lang('Help.next') ?></div>
                                <a href="<?= esc($next['url'], 'attr') ?>" rel="next"><?= esc($next['title']) ?> &rarr;</a>
                            <?php endif ?></div>
                        </nav>
                    <?php endif ?>
                    <?php if ($editUrl !== null): ?>
                        <p class="small mt-4"><a href="<?= esc($editUrl, 'attr') ?>" rel="nofollow"><i class="bi bi-pencil me-1"></i><?= lang('Help.edit') ?></a></p>
                    <?php endif ?>
                </div>
                <?php if ($toc !== []): ?>
                    <aside class="d-none d-xl-block col-xl-2">
                        <div class="help-sticky small">
                            <div class="fw-semibold mb-2"><?= lang('Help.on-this-page') ?></div>
                            <ul class="list-unstyled">
                                <?php foreach ($toc as $item): ?>
                                    <li class="mb-1 <?= $item['level'] === 3 ? 'ms-3' : '' ?>"><a href="#<?= esc($item['id'], 'attr') ?>"><?= esc($item['text']) ?></a></li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    </aside>
                <?php endif ?>
            </div>
        </div>
    </section>
<?php $this->endSection() ?>
