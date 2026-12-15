<?php
/**
 * A Terms of Service or Privacy Policy page; see App\Controllers\Home::legalPage()
 * @var string      $slug     terms-of-service or privacy-policy
 * @var string      $locale
 * @var array|null  $document The version shown, from the API: version_label, effective_from, locale, body
 * @var list<array> $versions Every version in effect so far, newest first
 * @var string|null $fallback The site's own copy, when the API could not be reached
 */
$this->extend('_layout');
$markdown  = $document['body'] ?? $fallback ?? '';
$latest    = $versions[0]['version_label'] ?? null;
$isLatest  = $document === null || $document['version_label'] === $latest;
$pageUrl   = base_url($locale . '/' . $slug);
// Rendered here rather than in the browser: search engines and visitors without JavaScript see the text, and no
// script is loaded from a CDN. Raw HTML in the Markdown is escaped and unsafe links (javascript:…) dropped.
$converter = new \League\CommonMark\GithubFlavoredMarkdownConverter(['html_input' => 'escape', 'allow_unsafe_links' => false, 'max_nesting_level' => 50]);
$html      = (string) $converter->convert($markdown);
// The page title is the page's only h1: a document with its own # title has its headings moved one level down
$html      = ! str_contains($html, '<h1') ? $html : preg_replace_callback('#<(/?)h([1-5])\b#', static fn (array $m): string => '<' . $m[1] . 'h' . ($m[2] + 1), $html);
?>
<?= $this->section('content') ?>
    <div class="page-title dark-background" style="background-image: url(<?= assets_url('img/website/hero-img-' . $locale . '.webp') ?>);">
        <div class="container position-relative">
            <h1><?= lang('Meta.page-title.' . $slug) ?></h1>
        </div>
    </div>
        <section id="content-section" class="starter-section section mt-5">
            <div class="container mt-5" data-aos="fade-up">
                <div class="row">
                    <div class="col col-lg-10 col-xl-8">
                        <?php if ($document !== null): ?>
                            <?php if (! $isLatest): ?>
                                <div class="alert alert-warning" role="status">
                                    <?= lang('Legal.earlier-version') ?> <a href="<?= esc($pageUrl, 'attr') ?>"><?= lang('Legal.read-current') ?></a>
                                </div>
                            <?php endif ?>
                            <p class="text-muted small" data-legal-version="<?= esc($document['version_label'], 'attr') ?>">
                                <?= lang('Legal.version', [esc($document['version_label']), esc(formatDate((string) $document['effective_from'], $locale))]) ?>
                            </p>
                        <?php endif ?>
                        <div id="markdown"><?= $html ?></div>
                        <?php if (count($versions) > 1): ?>
                            <h2 class="h5 mt-5"><?= lang('Legal.all-versions') ?></h2>
                            <ul class="list-unstyled">
                                <?php foreach ($versions as $i => $version): ?>
                                    <?php $url = $i === 0 ? $pageUrl : $pageUrl . '/v/' . rawurlencode($version['version_label']); ?>
                                    <li>
                                        <?php if ($document !== null && $version['version_label'] === $document['version_label']): ?>
                                            <strong><?= esc($version['version_label']) ?></strong>
                                        <?php else: ?>
                                            <a href="<?= esc($url, 'attr') ?>"><?= esc($version['version_label']) ?></a>
                                        <?php endif ?>
                                        <span class="text-muted small">
                                            &middot; <?= lang('Legal.effective-from', [esc(formatDate((string) $version['effective_from'], $locale))]) ?>
                                            <?php if ($i === 0): ?>&middot; <?= lang('Legal.current') ?><?php endif ?>
                                        </span>
                                    </li>
                                <?php endforeach ?>
                            </ul>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </section>
<?php $this->endSection() ?>
