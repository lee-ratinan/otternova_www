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
    <section id="notify-me" class="contact section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-7" data-aos="fade-up" data-aos-duration="800">
                    <div class="contact-form-container mb-3">
                        <h2><?= lang('NotifyMe.title') ?></h2>
                        <p><?= lang('NotifyMe.subtitle') ?></p>
                        <form action="<?= base_url('submit-notify-me') ?>" method="post" class="php-email-form">
                            <div class="form-group">
                                <label for="email" class="mb-2"><?= lang('NotifyMe.email') ?></label>
                                <input type="email" class="form-control" name="email" id="email" maxlength="128" autocomplete="email" required>
                            </div>
                            <input type="hidden" name="locale" value="<?= $locale ?>">
                            <input type="hidden" name="form_token" value="<?= esc($formToken) ?>">
                            <?php /* honeypot: hidden from people, so only a bot fills it in */ ?>
                            <div aria-hidden="true" style="position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden">
                                <label for="website">Website</label>
                                <input type="text" name="website" id="website" value="" tabindex="-1" autocomplete="off">
                            </div>
                            <div class="my-3" aria-live="polite">
                                <div class="loading"><?= lang('NotifyMe.loading') ?></div>
                                <div class="error-message"></div>
                                <div class="sent-message"><?= lang('NotifyMe.complete') ?></div>
                            </div>
                            <div class="form-submit">
                                <button class="w-100" type="submit"><?= lang('NotifyMe.send') ?></button>
                            </div>
                            <p class="text-center mt-3"><?= lang('NotifyMe.privacy', [base_url($locale . '/privacy-policy')]) ?></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="<?= assets_url('vendor/php-email-form/validate.js') ?>"></script>
<?php $this->endSection() ?>
