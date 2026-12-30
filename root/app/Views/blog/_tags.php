<?php
/**
 * A post's tags, each a link to the list of its posts
 * @var string      $locale
 * @var list<array> $tags id, name
 */
use App\Controllers\Blog;
?>
<?php if ($tags !== []): ?>
    <ul class="blog-tags" aria-label="<?= esc(lang('Blog.tags'), 'attr') ?>">
        <?php foreach ($tags as $tag): ?>
            <li><a href="<?= esc(Blog::listUrl($locale, $tag['id']), 'attr') ?>">#<?= esc($tag['name']) ?></a></li>
        <?php endforeach ?>
    </ul>
<?php endif ?>
