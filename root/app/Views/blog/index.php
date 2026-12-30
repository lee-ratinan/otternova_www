<?php
/**
 * The list of blog posts; see App\Controllers\Blog::index()
 * @var string          $locale
 * @var list<array>|null $posts from App\Libraries\BlogPosts::page(); null when the blog cannot be reached
 * @var int             $pages
 * @var int             $page
 * @var array|null      $tag   id, name; null when every post is listed
 */
use App\Controllers\Blog;

$this->extend('_layout');
$tagId = $tag['id'] ?? 0;
// the first, the last and the pages around this one; a gap between them is shown as …
$numbers = array_values(array_unique(array_filter([1, $page - 1, $page, $page + 1, $pages], static fn (int $n) => $n >= 1 && $n <= $pages)));
?>
<?= $this->section('content') ?>
    <?= $this->include('blog/_style') ?>
    <div class="page-title dark-background" style="background-image: url(<?= assets_url('img/website/hero-img-' . $locale . '.webp') ?>);">
        <div class="container position-relative">
            <h1><?= lang('Meta.page-title.blog') ?></h1>
            <p><?= lang('Meta.description.blog') ?></p>
        </div>
    </div>
    <section id="blog" class="section">
        <div class="container">
            <?php if ($tag !== null): ?>
                <p class="mb-4">
                    <i class="bi bi-tag" aria-hidden="true"></i> <?= lang('Blog.tagged', [esc($tag['name'])]) ?>
                    <a class="ms-2" href="<?= esc(Blog::listUrl($locale), 'attr') ?>"><?= lang('Blog.all-posts') ?></a>
                </p>
            <?php endif ?>
            <?php if ($posts === null): ?>
                <p role="status"><?= lang('Blog.unavailable') ?></p>
            <?php elseif ($posts === []): ?>
                <p><?= lang('Blog.empty') ?></p>
            <?php endif ?>
            <div class="row g-4">
                <?php foreach ($posts ?? [] as $post): ?>
                    <?php $url = esc(Blog::postUrl($locale, $post['key']), 'attr'); ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="blog-card h-100">
                            <?php if ($post['image'] !== null): ?>
                                <a href="<?= $url ?>" tabindex="-1" aria-hidden="true"><img class="blog-card-img" src="<?= esc($post['image']['medium'], 'attr') ?>" alt="" loading="lazy"></a>
                            <?php endif ?>
                            <div class="blog-card-body">
                                <p class="blog-meta"><time datetime="<?= esc($post['date'], 'attr') ?>"><?= esc(formatDate($post['date'], $locale)) ?></time></p>
                                <h2 class="h5" lang="<?= esc($post['locale'], 'attr') ?>"><a href="<?= $url ?>"><?= esc($post['title']) ?></a></h2>
                                <p class="blog-excerpt" lang="<?= esc($post['locale'], 'attr') ?>"><?= esc($post['excerpt']) ?></p>
                                <?= view('blog/_tags', ['tags' => $post['tags'], 'locale' => $locale], ['saveData' => false]) ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach ?>
            </div>
            <?php if ($pages > 1): ?>
                <nav class="mt-5" aria-label="<?= esc(lang('Blog.pages'), 'attr') ?>">
                    <ul class="pagination blog-pagination justify-content-center flex-wrap">
                        <?php if ($page > 1): ?>
                            <li class="page-item"><a class="page-link" rel="prev" href="<?= esc(Blog::listUrl($locale, $tagId, $page - 1), 'attr') ?>"><?= lang('Blog.previous') ?></a></li>
                        <?php endif ?>
                        <?php foreach ($numbers as $i => $n): ?>
                            <?php if ($i > 0 && $n > $numbers[$i - 1] + 1): ?>
                                <li class="page-item disabled" aria-hidden="true"><span class="page-link">…</span></li>
                            <?php endif ?>
                            <li class="page-item <?= $n === $page ? 'active' : '' ?>"><a class="page-link" href="<?= esc(Blog::listUrl($locale, $tagId, $n), 'attr') ?>" <?= $n === $page ? 'aria-current="page"' : '' ?>><?= $n ?></a></li>
                        <?php endforeach ?>
                        <?php if ($page < $pages): ?>
                            <li class="page-item"><a class="page-link" rel="next" href="<?= esc(Blog::listUrl($locale, $tagId, $page + 1), 'attr') ?>"><?= lang('Blog.next') ?></a></li>
                        <?php endif ?>
                    </ul>
                </nav>
            <?php endif ?>
        </div>
    </section>
<?php $this->endSection() ?>
