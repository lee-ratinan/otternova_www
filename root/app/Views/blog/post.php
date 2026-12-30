<?php
/**
 * One blog post; see App\Controllers\Blog::show()
 * @var string $locale
 * @var array  $post from App\Libraries\BlogPosts::find()
 */
use App\Controllers\Blog;

$this->extend('_layout');
?>
<?= $this->section('content') ?>
    <?= $this->include('blog/_style') ?>
    <div class="page-title dark-background" style="background-image: url(<?= assets_url('img/website/hero-img-' . $locale . '.webp') ?>);">
        <div class="container position-relative">
            <h1 lang="<?= esc($post['locale'], 'attr') ?>"><?= esc($post['title']) ?></h1>
        </div>
    </div>
    <section id="blog-post" class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 col-xl-8">
                    <p><a href="<?= esc(Blog::listUrl($locale), 'attr') ?>">&larr; <?= lang('Blog.all-posts') ?></a></p>
                    <p class="blog-meta">
                        <time datetime="<?= esc($post['date'], 'attr') ?>"><?= esc(formatDate($post['date'], $locale)) ?></time><?php if ($post['author'] !== ''): ?> · <?= esc($post['author']) ?><?php endif ?>
                    </p>
                    <?php if ($post['image'] !== null): ?>
                        <img class="blog-cover" src="<?= esc($post['image']['full'], 'attr') ?>" alt="<?= esc($post['image']['alt'], 'attr') ?>">
                    <?php endif ?>
                    <?php /* HTML written in our own WordPress; the content security policy keeps scripts in it from running */ ?>
                    <article class="blog-content" lang="<?= esc($post['locale'], 'attr') ?>"><?= $post['html'] ?></article>
                    <?= view('blog/_tags', ['tags' => $post['tags'], 'locale' => $locale], ['saveData' => false]) ?>
                </div>
            </div>
        </div>
    </section>
<?php $this->endSection() ?>
