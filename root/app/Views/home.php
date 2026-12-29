<?php $this->extend('_layout'); ?>
<?= $this->section('content') ?>
    <section id="hero" class="hero home-v2 home-hero section dark-background">
        <div class="hero-background">
            <img src="<?= assets_url('img/website/hero-img-' . $locale . '.webp') ?>" alt="" fetchpriority="high"
                 data-aos="fade-in" data-aos-duration="1000">
            <div class="overlay"></div>
            <div class="home-hero-grid" aria-hidden="true"></div>
            <div class="home-hero-glow" aria-hidden="true"></div>
        </div>
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <div class="hero-content">
                        <span class="hero-badge" data-aos="fade-up" data-aos-duration="500"><span class="home-badge-dot" aria-hidden="true"></span><?= lang('Home.hero.badge') ?></span>
                        <h1 data-aos="fade-up" data-aos-duration="700"><?= lang('Home.hero.title') ?></h1>
                        <p data-aos="fade-up" data-aos-duration="900"><?= lang('Home.hero.description') ?></p>
                        <div class="hero-actions" data-aos="fade-up" data-aos-duration="1000">
                            <a href="<?= base_url($locale . '/solutions') ?>" class="btn-primary"><span><?= lang('Home.hero.explore-services') ?></span><i class="bi bi-arrow-right"></i></a>
                            <a href="<?= getenv('LINK_CLIENT') ?>" class="btn-secondary"><span><?= lang('Home.hero.count-me-in') ?></span></a>
                            <!-- TODO: add the video -->
                            <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="btn-secondary glightbox d-none">
                                <i class="bi bi-play-circle"></i>
                                <span><?= lang('Home.hero.watch-demo') ?></span>
                            </a>
                        </div>
                        <div class="hero-stats" data-aos="fade-up" data-aos-duration="1200">
                            <div class="stat-item">
                                <span class="stat-number"><?= lang('Home.hero.stats.uptime-target.value') ?></span>
                                <span class="stat-label"><?= lang('Home.hero.stats.uptime-target.label') ?></span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number"><?= lang('Home.hero.stats.support-sla.value') ?></span>
                                <span class="stat-label"><?= lang('Home.hero.stats.support-sla.label') ?></span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-number"><?= lang('Home.hero.stats.human-tested.value') ?></span>
                                <span class="stat-label"><?= lang('Home.hero.stats.human-tested.label') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="home-feature-grid">
                        <div class="home-feature" data-aos="fade-up" data-aos-duration="500">
                            <span class="home-feature-icon"><i class="bi bi-currency-dollar"></i></span>
                            <span class="home-feature-label"><?= lang('Home.hero.features.economical') ?></span>
                        </div>
                        <div class="home-feature" data-aos="fade-up" data-aos-duration="700">
                            <span class="home-feature-icon"><i class="bi bi-speedometer2"></i></span>
                            <span class="home-feature-label"><?= lang('Home.hero.features.flexible') ?></span>
                        </div>
                        <div class="home-feature" data-aos="fade-up" data-aos-duration="600">
                            <span class="home-feature-icon"><i class="bi bi-emoji-smile"></i></span>
                            <span class="home-feature-label"><?= lang('Home.hero.features.convenience') ?></span>
                        </div>
                        <div class="home-feature" data-aos="fade-up" data-aos-duration="800">
                            <span class="home-feature-icon"><i class="bi bi-shield-check"></i></span>
                            <span class="home-feature-label"><?= lang('Home.hero.features.secure') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="featured-services" class="featured-services home-v2 home-services section light-background">
        <!-- Section Title -->
        <div class="container section-title">
            <h2 data-aos="fade-up" data-aos-duration="600"><?= lang('Home.featured-services.title') ?></h2>
            <p data-aos="fade-up" data-aos-duration="800"><?= lang('Home.featured-services.description') ?></p>
        </div><!-- End Section Title -->
        <div class="container">
            <div class="row align-items-center gy-5 home-services-intro">
                <div class="col-lg-6 order-lg-2">
                    <div class="services-content" data-aos="fade-up" data-aos-duration="900">
                        <span class="subtitle"><?= lang('Home.featured-services.subtitle') ?></span>
                        <h2><?= lang('Home.featured-services.heading') ?></h2>
                        <p><?= lang('Home.featured-services.intro-1') ?></p>
                        <p><?= lang('Home.featured-services.intro-2') ?></p>
                        <div class="mt-4">
                            <a href="<?= base_url($locale . '/solutions') ?>" class="btn-consultation"><span><?= lang('Home.featured-services.learn-more') ?></span><i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <div class="home-services-media" data-aos="fade-up" data-aos-duration="1000">
                        <span class="home-services-frame" aria-hidden="true"></span>
                        <img src="<?= assets_url('img/website/our-impressive-services.webp') ?>" alt="<?= lang('Home.featured-services.image-alt') ?>" class="img-fluid">
                        <span class="home-services-dots" aria-hidden="true"></span>
                    </div>
                </div>
            </div>
            <?php
            $serviceCards = [
                ['key' => 'business-management', 'icon' => 'bi-suitcase-lg'],
                ['key' => 'user-management', 'icon' => 'bi-people'],
                ['key' => 'ecommerce-solutions', 'icon' => 'bi-bag-check'],
                ['key' => 'webpage-solutions', 'icon' => 'bi-globe'],
                ['key' => 'ai-solutions', 'icon' => 'bi-lightbulb'],
            ];
            ?>
            <div class="home-service-grid">
                <?php foreach ($serviceCards as $index => $card) : ?>
                <article class="home-service-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="<?= $index * 100 ?>">
                    <div class="home-service-top">
                        <span class="home-service-icon"><i class="bi <?= $card['icon'] ?>"></i></span>
                        <span class="home-service-number"><?= sprintf('%02d', $index + 1) ?></span>
                    </div>
                    <h3><?= lang('Home.featured-services.cards.' . $card['key'] . '.title') ?></h3>
                    <p><?= lang('Home.featured-services.cards.' . $card['key'] . '.description') ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <section id="faq" class="faq home-v2 home-faq section">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-4">
                    <div class="home-faq-intro" data-aos="fade-up" data-aos-duration="800">
                        <span class="home-faq-mark" aria-hidden="true"><i class="bi bi-chat-square-text"></i></span>
                        <h2><?= lang('Home.faq.title') ?></h2>
                        <p><?= lang('Home.faq.description') ?></p>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="faq-wrapper">
                        <?php for ($i = 1; $i <= 7; $i++) : ?>
                        <div class="faq-item <?= (1 == $i ? 'faq-active' : '') ?>" data-aos="fade-up" data-aos-duration="600" data-aos-delay="<?= ($i - 1) * 60 ?>">
                            <div class="faq-header">
                                <span class="home-faq-number"><?= sprintf('%02d', $i) ?></span>
                                <h3><button type="button" class="faq-question" aria-expanded="<?= 1 == $i ? 'true' : 'false' ?>" aria-controls="faq-answer-<?= $i ?>"><?= lang('Home.faq.item-' . $i . '.question') ?></button></h3>
                                <div class="faq-toggle" aria-hidden="true">
                                    <i class="bi bi-plus"></i>
                                    <i class="bi bi-dash"></i>
                                </div>
                            </div>
                            <div class="faq-content" id="faq-answer-<?= $i ?>">
                                <div class="content-inner">
                                    <p><?= lang('Home.faq.item-' . $i . '.answer') ?></p>
                                </div>
                            </div>
                        </div><!-- End FAQ Item -->
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <style>
        .faq-question { background: none; border: 0; padding: 0; margin: 0; font: inherit; color: inherit; text-align: inherit; cursor: pointer; }
        .faq-question:focus-visible { outline: 2px solid var(--accent-color); outline-offset: 4px; }
    </style>
    <script <?= csp_script_nonce() ?>>
        // main.js opens and closes an answer on a click on its header; say so to screen readers
        document.querySelector('.faq-wrapper').addEventListener('click', () => {
            document.querySelectorAll('.faq-item').forEach((item) => {
                item.querySelector('.faq-question').setAttribute('aria-expanded', item.classList.contains('faq-active') ? 'true' : 'false');
            });
        });
    </script>
<?php $this->endSection() ?>
