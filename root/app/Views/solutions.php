<?php $this->extend('_layout'); ?>
<?= $this->section('content') ?>
<?php
$features = [
    'website-builder'     => 'bi-globe2',
    'appointment-booking' => 'bi-calendar-check',
    'group-sessions'      => 'bi-people',
    'sell-products'       => 'bi-bag-check',
    'easy-payments'       => 'bi-bank',
    'smart-dashboard'     => 'bi-gear-wide-connected',
    'reports-insights'    => 'bi-graph-up-arrow',
];
$reasons  = ['ai-limits', 'reviewing', 'hosting', 'payments', 'upkeep', 'time'];
?>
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
    <section id="about" class="sol-intro section">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <div class="sol-intro-content" data-aos="fade-right" data-aos-duration="600">
                        <h2><?= lang('Solutions.about.title') ?></h2>
                        <p class="sol-lead"><?= lang('Solutions.about.lead') ?></p>
                        <a href="<?= getenv('LINK_CLIENT') ?>" class="sol-btn"><span><?= lang('Solutions.about.create-account') ?></span><i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="sol-intro-media" data-aos="fade-left" data-aos-duration="800">
                        <div class="sol-intro-frame">
                            <img src="<?= assets_url('img/website/hero-solutions-1.webp') ?>" alt="<?= lang('Solutions.about.image-alt') ?>" class="img-fluid">
                        </div>
                        <div class="sol-badge" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                            <i class="bi bi-award"></i>
                            <div>
                                <h3><?= lang('Solutions.about.support-locals.title') ?></h3>
                                <span><?= lang('Solutions.about.support-locals.description') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="features" class="services section">
        <div class="container section-title" data-aos="fade-up" data-aos-duration="800">
            <h2><?= lang('Solutions.about.features-title') ?></h2>
        </div>
        <div class="container">
            <div class="sol-feature-grid">
                <?php $i = 0; foreach ($features as $key => $icon): ?>
                <div class="<?= 0 === $i ? 'sol-feature-wide' : '' ?>" data-aos="fade-up" data-aos-duration="600" data-aos-delay="<?= ($i % 4) * 80 ?>">
                    <div class="service-card <?= 0 === $i ? 'featured' : '' ?>">
                        <div class="service-bg"></div>
                        <div class="service-icon"><i class="bi <?= $icon ?>"></i></div>
                        <div class="service-content">
                            <h3><?= lang('Solutions.about.features.' . $key . '.title') ?></h3>
                            <p><?= lang('Solutions.about.features.' . $key . '.description') ?></p>
                        </div>
                    </div>
                </div>
                <?php $i++; endforeach ?>
            </div>
        </div>
    </section>
    <section id="use-cases" class="sol-use-cases section" aria-label="<?= esc(lang('Solutions.use-cases-label')) ?>">
        <div class="container">
            <div class="sol-use-case-slider swiper init-swiper" data-aos="fade-up" data-aos-duration="800">
                <script type="application/json" class="swiper-config">
                    {
                        "loop": true,
                        "speed": 800,
                        "autoplay": {
                            "delay": 5000
                        },
                        "slidesPerView": 1.3,
                        "spaceBetween": 20,
                        "pagination": {
                            "el": ".swiper-pagination",
                            "type": "bullets",
                            "clickable": true
                        },
                        "navigation": {
                            "nextEl": ".swiper-button-next",
                            "prevEl": ".swiper-button-prev"
                        },
                        "breakpoints": {
                            "576": {
                                "slidesPerView": 2.3
                            },
                            "992": {
                                "slidesPerView": 3.3
                            },
                            "1200": {
                                "slidesPerView": 4,
                                "spaceBetween": 24
                            }
                        }
                    }
                </script>
                <div class="swiper-wrapper">
                    <?php foreach (lang('Solutions.use-cases') as $key => $value): ?>
                    <div class="swiper-slide">
                        <div class="sol-use-case">
                            <img src="<?= assets_url('img/solution-use-cases/' . $key . '.webp') ?>" alt="" loading="lazy">
                            <h3><?= $value ?></h3>
                        </div>
                    </div>
                    <?php endforeach ?>
                </div>
                <div class="sol-slider-nav">
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-next"></div>
                </div>
            </div>
        </div>
    </section>
    <section id="why-us" class="sol-why section">
        <div class="container section-title" data-aos="fade-up" data-aos-duration="800">
            <h2><?= lang('Solutions.why-us.title') ?></h2>
            <p class="sol-why-lead"><?= lang('Solutions.why-us.lead') ?></p>
        </div>
        <div class="container">
            <div class="sol-why-question" data-aos="fade-up" data-aos-duration="800">
                <h3><?= lang('Solutions.why-us.question') ?></h3>
                <p><?= lang('Solutions.why-us.answer') ?></p>
            </div>
            <div class="sol-why-rows">
                <?php foreach ($reasons as $reason): ?>
                <article class="sol-why-row" data-aos="fade-up" data-aos-duration="600">
                    <img src="<?= assets_url('img/solution-why-us/' . $reason . '.svg') ?>" alt="" width="600" height="400" loading="lazy">
                    <div class="sol-why-text">
                        <h4><?= lang('Solutions.why-us.reasons.' . $reason . '.title') ?></h4>
                        <h5><?= lang('Solutions.why-us.on-your-own') ?></h5>
                        <p><?= lang('Solutions.why-us.reasons.' . $reason . '.on-your-own') ?></p>
                        <div class="sol-why-with">
                            <h5><i class="bi bi-check-circle-fill" aria-hidden="true"></i><?= lang('Solutions.why-us.with-us') ?></h5>
                            <p><?= lang('Solutions.why-us.reasons.' . $reason . '.with-us') ?></p>
                        </div>
                    </div>
                </article>
                <?php endforeach ?>
            </div>
        </div>
    </section>
    <section id="contact-cta" class="sol-cta section">
        <div class="container">
            <div class="sol-cta-panel" data-aos="fade-up" data-aos-duration="800">
                <div class="row align-items-center g-0">
                    <div class="col-lg-7">
                        <div class="sol-cta-content">
                            <span class="sol-eyebrow"><?= lang('Solutions.featured-services.title') ?> <?= lang('Solutions.featured-services.description') ?></span>
                            <h2><?= lang('Solutions.featured-services.heading') ?></h2>
                            <p><?= lang('Solutions.featured-services.intro') ?></p>
                            <a href="<?= base_url($locale . '/contact') ?>" class="sol-btn sol-btn-light"><span><?= lang('Solutions.featured-services.request-consultation') ?></span><i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="sol-cta-media">
                            <img src="<?= assets_url('img/website/hero-solutions-2.webp') ?>" alt="<?= lang('Solutions.featured-services.image-alt') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script <?= csp_script_nonce() ?>>
        // Occupation images stay lazy until the carousel is about to scroll into view.
        // Then load them all, drop the occupations without an image, and rebuild the carousel.
        window.addEventListener('load', () => setTimeout(() => {
            const slider = document.querySelector('.sol-use-case-slider');
            const observer = new IntersectionObserver(async (entries) => {
                if (!entries.some((entry) => entry.isIntersecting)) return;
                observer.disconnect();
                const images = [...slider.querySelectorAll('.sol-use-case img')];
                await Promise.all(images.map((img) => {
                    img.loading = 'eager';
                    return img.decode().catch(() => {});
                }));
                const missing = images.filter((img) => img.naturalWidth === 0);
                if (missing.length === 0) return;
                slider.swiper.destroy();
                missing.forEach((img) => img.closest('.swiper-slide').remove());
                new Swiper(slider, JSON.parse(slider.querySelector('.swiper-config').textContent));
            }, {rootMargin: '800px 0px'});
            observer.observe(slider);
        }));
    </script>
<?php $this->endSection() ?>
