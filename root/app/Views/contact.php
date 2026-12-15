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
    <section id="contact" class="contact section">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-6" data-aos="fade-up" data-aos-duration="1200">
                    <div class="contact-form-container mb-3">
                        <h2><?= lang('Contact.form.title') ?></h2>
                        <p><?= lang('Contact.form.subtitle') ?></p>
                        <form action="<?= base_url('submit-contact-form') ?>" method="post" class="php-email-form">
                            <?php /* gaps between fields: 16px when stacked on mobile (mt-3), 24px between rows on desktop (pt-md-4) */ ?>
                            <div class="row">
                                <div class="col-md-6 form-group pt-md-4">
                                    <label for="name" class="visually-hidden"><?= lang('Contact.form.name') ?></label><input type="text" name="name" class="form-control" id="name" placeholder="<?= lang('Contact.form.name') ?>" autocomplete="name" maxlength="128" required>
                                </div>
                                <div class="col-md-6 form-group mt-3 mt-md-0 pt-md-4">
                                    <label for="email" class="visually-hidden"><?= lang('Contact.form.email') ?></label><input type="email" class="form-control" name="email" id="email" placeholder="<?= lang('Contact.form.email') ?>" autocomplete="email" maxlength="128" required>
                                </div>
                                <div class="col-md-6 form-group mt-3 mt-md-0 pt-md-4">
                                    <label for="phone" class="visually-hidden"><?= lang('Contact.form.phone') ?></label><input type="tel" class="form-control" name="phone" id="phone" placeholder="<?= lang('Contact.form.phone') ?>" autocomplete="tel" maxlength="32">
                                </div>
                                <div class="col-md-6 form-group mt-3 mt-md-0 pt-md-4">
                                    <label for="subject" class="visually-hidden"><?= lang('Contact.form.subject') ?></label>
                                    <select id="subject" name="subject" class="form-control" required>
                                        <option value="" disabled selected><?= lang('Contact.form.subject-options.select') ?></option>
                                        <option value="general"><?= lang('Contact.form.subject-options.general') ?></option>
                                        <option value="technical"><?= lang('Contact.form.subject-options.technical') ?></option>
                                        <option value="sales"><?= lang('Contact.form.subject-options.sales') ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group mt-3 mt-md-0 pt-md-4">
                                <label for="message" class="visually-hidden"><?= lang('Contact.form.message') ?></label>
                                <textarea class="form-control" name="message" id="message" rows="5" placeholder="<?= lang('Contact.form.message') ?>" required></textarea>
                            </div>
                            <input type="hidden" name="locale" value="<?= $locale ?>">
                            <input type="hidden" name="form_token" value="<?= esc($formToken) ?>">
                            <?php /* honeypot: hidden from people, so only a bot fills it in */ ?>
                            <div aria-hidden="true" style="position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden">
                                <label for="website">Website</label>
                                <input type="text" name="website" id="website" value="" tabindex="-1" autocomplete="off">
                            </div>
                            <div class="my-3" aria-live="polite">
                                <div class="loading"><?= lang('Contact.form.loading') ?></div>
                                <div class="error-message"></div>
                                <div class="sent-message"><?= lang('Contact.form.complete') ?></div>
                            </div>
                            <div class="form-submit">
                                <button class="w-100" type="submit"><?= lang('Contact.form.send') ?></button>
                            </div>
                            <p class="text-center mt-3"><?= lang('Contact.form.disclaimer') ?></p>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="contact-cards-container">
                        <div class="contact-card w-100" data-aos="fade-left" data-aos-duration="600">
                            <div class="icon-box">
                                <i class="bi bi-envelope" aria-hidden="true"></i>
                            </div>
                            <div class="contact-text">
                                <h3><?= lang('Contact.info.email') ?></h3>
                                <p><a href="mailto:<?= esc(getenv('OTTER_EMAIL'), 'attr') ?>"><?= esc(getenv('OTTER_EMAIL')) ?></a></p>
                            </div>
                        </div>
                        <div class="contact-card w-100" data-aos="fade-left" data-aos-duration="800">
                            <div class="icon-box">
                                <i class="bi bi-clock" aria-hidden="true"></i>
                            </div>
                            <div class="contact-text">
                                <h3><?= lang('Contact.info.open') ?></h3>
                                <p><?= lang('Contact.info.open-detail') ?></p>
                            </div>
                        </div>
                        <?php
                        $social = listOtterSocialMedia();
                        $socialString = '';
                        foreach ($social as $key => $value) {
                            if (!empty($value)) {
                                $socialString .= '<a href="' . esc($value, 'attr') . '" class="' . $key . '"><i class="bi bi-' . $key . ' me-3" aria-hidden="true"></i> ' . lang('Contact.social-media.' . $key) . '</a><br/>';
                            }
                        }
                        ?>
                        <div class="contact-card w-100 <?= (empty($socialString) ? 'd-none' : '') ?>" data-aos="fade-left" data-aos-duration="1000">
                            <div class="icon-box">
                                <i class="bi bi-share" aria-hidden="true"></i>
                            </div>
                            <div class="contact-text">
                                <h3><?= lang('Contact.info.social-media') ?></h3>
                                <?= $socialString ?>
                            </div>
                        </div>
                        <div class="contact-card w-100" data-aos="fade-left" data-aos-duration="1200">
                            <div class="display-6"><i class="bi bi-shield-check" aria-hidden="true"></i></div>
                            <p>
                                <b><?= lang('Contact.text.shield-1') ?></b><br/>
                                <?= lang('Contact.text.shield-2') ?>
                            </p>
                        </div>
                        <div class="contact-card w-100" data-aos="fade-left" data-aos-duration="1400">
                            <div class="display-6"><i class="bi bi-clock-history" aria-hidden="true"></i></div>
                            <p>
                                <b><?= lang('Contact.text.clock-1') ?></b><br/>
                                <?= lang('Contact.text.clock-2') ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="<?= assets_url('vendor/php-email-form/validate.js') ?>"></script>
<?php $this->endSection() ?>