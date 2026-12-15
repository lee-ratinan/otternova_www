<?php $this->extend('_layout'); ?>
<?= $this->section('content') ?>
    <div class="page-title dark-background" style="background-image: url(<?= assets_url('img/website/hero-img-' . $locale . '.webp') ?>);">
        <div class="container position-relative" data-aos="fade-left" data-aos-duration="800">
            <h1><?= lang('Meta.page-title.' . $slug) ?></h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="<?= base_url($locale . '/home') ?>"><?= lang('Meta.page-title.home') ?></a></li>
                    <li class="current"><?= lang('Meta.page-title.' . $slug) ?></li>
                </ol>
            </nav>
        </div>
    </div>
    <section id="story" class="about-v2 about-story section">
        <div class="container">
            <p class="about-intro" data-aos="fade-up" data-aos-duration="600"><?= lang('AboutUs.story.intro') ?></p>
            <p class="about-shape" data-aos="fade-up" data-aos-duration="600"><?= lang('AboutUs.story.shape') ?></p>
            <ol class="about-timeline">
                <?php foreach (lang('AboutUs.story.milestones') as $i => $milestone): ?>
                    <li data-aos="fade-up" data-aos-duration="600" data-aos-delay="<?= $i * 120 ?>">
                        <span class="about-date"><?= $milestone['date'] ?></span>
                        <span class="about-event"><?= $milestone['event'] ?></span>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>
    <section id="why" class="about-v2 about-why section light-background">
        <div class="container">
            <div class="row align-items-center gy-5 gx-lg-5">
                <div class="col-lg-6">
                    <div class="about-why-media p-0" data-aos="fade-up" data-aos-duration="800">
                        <img src="<?= assets_url('img/website/hero-about-us.webp') ?>" alt="<?= lang('AboutUs.why.image-alt') ?>" width="1200" height="800" class="img-fluid img-soft-edges">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-why-content" data-aos="fade-up" data-aos-duration="600">
                        <h2><?= lang('AboutUs.why.title') ?></h2>
                        <p class="about-lead"><?= lang('AboutUs.why.lead') ?></p>
                        <?php foreach (lang('AboutUs.why.description') as $line): ?>
                            <p><?= $line ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="offer" class="about-v2 about-offer section">
        <div class="container">
            <div class="sol-cta-panel" data-aos="fade-up" data-aos-duration="800">
                <div class="row align-items-center g-0">
                    <div class="col-lg-6">
                        <div class="sol-cta-content">
                            <h2><?= lang('AboutUs.offer.title') ?></h2>
                            <p><?= lang('AboutUs.offer.description') ?></p>
                            <div class="about-actions">
                                <button type="button" class="sol-btn" disabled><span><?= lang('AboutUs.offer.start-now') ?></span><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                                <a href="<?= base_url($locale . '/solutions') ?>" class="about-btn-outline"><?= lang('AboutUs.offer.learn-more') ?></a>
                            </div>
                            <p class="about-guarantee"><i class="bi bi-patch-check-fill" aria-hidden="true"></i><span><?= lang('AboutUs.offer.guarantee') ?></span></p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-benefits">
                            <?php foreach (['quick-setup' => 'bi-lightning-charge-fill', 'full-security' => 'bi-shield-check'] as $key => $icon): ?>
                                <div class="about-benefit">
                                    <i class="bi <?= $icon ?>" aria-hidden="true"></i>
                                    <div>
                                        <h3><?= lang('AboutUs.offer.benefits.' . $key . '.title') ?></h3>
                                        <p><?= lang('AboutUs.offer.benefits.' . $key . '.description') ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="team" class="about-v2 about-team section light-background d-none">
        <div class="container section-title" data-aos="fade-up" data-aos-duration="600">
            <h2><?= lang('AboutUs.team.title') ?></h2>
            <p><?= lang('AboutUs.team.description') ?></p>
        </div>
        <div class="container">
            <?php foreach ($teamMembers as $key => $member): ?>
                <?php $socials = array_filter($member['socials'] ?? $defaultSocials); ?>
                <div class="about-member-row" data-aos="fade-up" data-aos-duration="600">
                    <article class="about-member">
                        <div class="about-member-photo">
                            <img src="<?= assets_url('img/website/' . $member['image']) ?>" alt="" width="500" height="500" loading="lazy">
                            <?php if ($socials !== []): ?>
                                <div class="about-member-socials">
                                    <?php foreach ($socials as $icon => $url): ?>
                                        <a href="<?= esc($url, 'attr') ?>" aria-label="<?= esc(parse_url($url, PHP_URL_HOST), 'attr') ?>"><i class="bi bi-<?= esc($icon, 'attr') ?>" aria-hidden="true"></i></a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="about-member-content">
                            <h3><?= lang('AboutUs.team.members.' . $key . '.name') ?></h3>
                            <ul class="about-member-roles">
                                <?php foreach (lang('AboutUs.team.members.' . $key . '.role') as $role): ?>
                                    <li><?= $role ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <?php foreach (lang('AboutUs.team.members.' . $key . '.bio') as $bio): ?>
                                <p><?= $bio ?></p>
                            <?php endforeach; ?>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php $this->endSection() ?>