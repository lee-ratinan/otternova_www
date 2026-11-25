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
?>
<?= $this->section('content') ?>
    <div class="page-title dark-background" style="background-image: url(<?= assets_url('img/website/hero-img.webp') ?>);">
        <div class="container position-relative">
            <h1><?= lang('Meta.page-title.' . $slug) ?></h1>
        </div>
    </div>
    <main class="main">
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
                        <script type="application/json" id="source"><?= json_encode($markdown, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
                        <div id="markdown"></div>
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
    </main>
    <script src="https://cdn.jsdelivr.net/npm/marked@12.0.2/marked.min.js"></script>
    <script>
        document.getElementById('markdown').innerHTML = marked.parse(JSON.parse(document.getElementById('source').textContent));
    </script>
<?php $this->endSection() ?>
