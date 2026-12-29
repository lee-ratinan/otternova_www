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
    <section id="pricing" class="pricing pricing-v2 section">
        <div class="container">
            <!-- Plan cards -->
            <div class="row g-4 justify-content-center align-items-stretch pricing-plans">
                <?php $i = 1; ?>
                <?php foreach ($plans as $planSlug => $plan): ?>
                    <!-- <?= esc($planSlug) ?> plan -->
                    <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="<?= $i * 400 ?>">
                        <?php $i++; ?>
                        <div class="pricing-item pricing-card<?= $plan['recommended'] ? ' featured' : '' ?>">
                            <?php if ($plan['recommended']): ?>
                                <div class="pricing-badge"><i class="bi bi-lightning-charge-fill"></i> <?= lang('Pricing.recommended') ?></div>
                            <?php endif; ?>
                            <div class="pricing-card-head">
                                <div class="pricing-icon">
                                    <i class="bi bi-<?= esc($plan['icon'], 'attr') ?>"></i>
                                </div>
                                <h2><?= lang('Pricing.plans.' . $planSlug . '.name') ?></h2>
                            </div>
                            <p class="description pricing-card-desc"><?= lang('Pricing.plans.' . $planSlug . '.description') ?></p>
                            <div class="pricing-card-price">
                                <?php if (in_array($planSlug, ['boost', 'velocity', 'quantum'])): ?>
                                    <div class="price">
                                        <span class="currency"><?= $pricing[$countryCode]['currencyCode'] ?></span><span class="amount"><?= number_format($plan['price'][0]) ?></span><span class="period"><?= lang('Pricing.per-month') ?></span>
                                    </div>
                                    <?php
                                    $fullYearPricing = $plan['price'][0] * 12;
                                    $saving          = ($fullYearPricing - $plan['price'][1]) / $fullYearPricing * 100;
                                    ?>
                                    <div class="pricing-yearly">
                                        <p class="pricing-yearly-price"><?= lang('Pricing.or') ?> <?= $pricing[$countryCode]['currencyCode'] ?><?= number_format($plan['price'][1]) ?><?= lang('Pricing.per-year') ?></p>
                                        <p class="pricing-saving"><?= lang('Pricing.saving', [$pricing[$countryCode]['currencyCode'], number_format($fullYearPricing), number_format($saving, 2)]) ?></p>
                                    </div>
                                <?php elseif ('nova' == $planSlug): ?>
                                    <div class="price">
                                        <span class="currency"><?= $pricing[$countryCode]['currencyCode'] ?></span><span class="amount">?</span>
                                        <span class="period"><?= lang('Pricing.contact-sales') ?></span>
                                    </div>
                                <?php else: ?>
                                    <div class="price">
                                        <span class="currency"><?= $pricing[$countryCode]['currencyCode'] ?></span><span class="amount">0</span><span class="period"><?= lang('Pricing.forever') ?></span>
                                    </div>
                                    <div class="pricing-yearly pricing-yearly-empty" aria-hidden="true"></div>
                                <?php endif; ?>
                            </div>
                            <div class="pricing-card-cta">
                                <?php if ('nova' == $planSlug): ?>
                                    <a class="btn-pricing" href="<?= base_url($locale . '/contact') ?>"><?= lang('Contact.form.title') ?> <i class="bi bi-arrow-right"></i></a>
                                <?php else: ?>
                                    <a href="<?= getenv('LINK_CLIENT') ?>" class="btn-pricing"><?= lang('Pricing.buy-now') ?> <i class="bi bi-arrow-right"></i></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div><!-- End <?= esc($planSlug) ?> plan -->
                <?php endforeach; ?>
                <div class="col-12" data-aos="fade-up" data-aos-duration="800">
                    <p class="pricing-note"><i class="bi bi-info-circle"></i> <?= lang('Pricing.tax-info') ?></p>
                </div>
            </div>

            <!-- Regional pricing banner -->
            <div class="row mt-5 justify-content-center">
                <div class="col-12" data-aos="fade-left" data-aos-duration="800">
                    <div class="pricing-region-banner">
                        <i class="bi bi-globe-asia-australia" aria-hidden="true"></i>
                        <h2 class="visually-hidden"><?= lang('Pricing.regional-soon') ?></h2>
                        <?php /* the same line typed in several languages: decoration, so hidden from screen readers */ ?>
                        <p id="typing-target" class="pricing-typing" aria-hidden="true" data-lang="en-US;ja;id;zh-TW;ms" data-text="More regional pricing coming soon!;各国向けの料金プランを近日公開！;Harga khusus untuk negara Anda akan segera tersedia!;即將推出各地區專屬價格！;Harga mengikut negara akan datang tidak lama lagi!"></p>
                    </div>
                </div>
            </div>

            <!-- Comparison table -->
            <div class="row mt-5 justify-content-center">
                <div class="col-12">
                    <div class="pricing-compare" data-aos="fade-up" data-aos-duration="800">
                        <div class="table-responsive">
                            <table class="table table-borderless table-pricing-v2">
                                <thead>
                                <tr>
                                    <td class="compare-label"></td>
                                    <?php foreach ($plans as $planSlug => $data): ?>
                                        <th class="compare-plan<?= $data['recommended'] ? ' is-featured' : '' ?>" scope="col">
                                            <i class="bi bi-<?= esc($data['icon'], 'attr') ?>" aria-hidden="true"></i>
                                            <span><?= lang('Pricing.plans.' . $planSlug . '.name') ?></span>
                                        </th>
                                    <?php endforeach; ?>
                                </tr>
                                </thead>
                                <tbody>
                                <tr class="compare-group">
                                    <th scope="rowgroup" colspan="<?= count($plans) + 1 ?>"><i class="bi bi-tag"></i> <?= lang('Pricing.price') ?></th>
                                </tr>
                                <tr>
                                    <th class="compare-label fw-normal" scope="row"><?= lang('Pricing.price-per-month') ?></th>
                                    <?php foreach ($plans as $planSlug => $data): ?>
                                        <td class="compare-value<?= $data['recommended'] ? ' is-featured' : '' ?>"><?= 0 < $data['price'][0] ? formatCurrency($data['price'][0], $pricing[$countryCode]['iso4217']) : '<span class="compare-none" aria-label="' . esc(lang('Pricing.not-included'), 'attr') . '">-</span>' ?></td>
                                    <?php endforeach; ?>
                                </tr>
                                <tr>
                                    <th class="compare-label fw-normal" scope="row"><?= lang('Pricing.price-per-year') ?></th>
                                    <?php foreach ($plans as $planSlug => $data): ?>
                                        <td class="compare-value<?= $data['recommended'] ? ' is-featured' : '' ?>"><?= 0 < $data['price'][1] ? formatCurrency($data['price'][1], $pricing[$countryCode]['iso4217']) : '<span class="compare-none">-</span>' ?></td>
                                    <?php endforeach; ?>
                                </tr>
                                <tr class="compare-group">
                                    <th scope="rowgroup" colspan="<?= count($plans) + 1 ?>"><i class="bi bi-ui-checks-grid"></i> <?= lang('Pricing.features.name') ?></th>
                                </tr>
                                <?php foreach ($limits['keys'] as $feature_key => $icon): ?>
                                    <tr>
                                        <th class="compare-label fw-normal" scope="row"><span class="compare-icon" aria-hidden="true"><?= $icon ?></span><?= lang('Pricing.features.' . $feature_key, str_starts_with($feature_key, 'ai_credit_') ? [$limits['aiCreditWindowDays']] : []) ?></th>
                                        <?php foreach ($plans as $planSlug => $dummy): ?>
                                            <?php $value = $limits['data'][$planSlug][$feature_key]; ?>
                                            <td class="compare-value<?= $dummy['recommended'] ? ' is-featured' : '' ?>">
                                                <?php if (!$value) : ?>
                                                    <i class="bi bi-ban compare-no" aria-hidden="true"></i><span class="visually-hidden"><?= lang('Pricing.not-included') ?></span>
                                                <?php elseif (true === $value) : ?>
                                                    <i class="bi bi-check-circle-fill compare-yes" aria-hidden="true"></i><span class="visually-hidden"><?= lang('Pricing.included') ?></span>
                                                <?php else : ?>
                                                    <?= $value ?>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment methods -->
            <div class="row mt-5 justify-content-center">
                <div class="col-lg-8" data-aos="fade-up" data-aos-duration="800">
                    <div class="payment-methods pricing-payments">
                        <h2><i class="bi bi-wallet2" aria-hidden="true"></i> <?= lang('Pricing.payment-methods.title') ?></h2>
                        <div class="pricing-payment-list">
                            <span class="pricing-payment-chip"><i class="bi bi-bank"></i> <?= lang('Pricing.payment-methods.bank-transfer') ?></span>
                            <span class="pricing-payment-chip">
                                <img src="<?= assets_url('img/payment/promptpay.webp') ?>" alt="<?= lang('Pricing.payment-methods.promptpay') ?>" title="<?= lang('Pricing.payment-methods.promptpay') ?>" />
                                <?= lang('Pricing.payment-methods.promptpay') ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5 g-3 justify-content-center d-none">
                <div class="col text-center">
                    <p><?= lang('Pricing.check-other-country') ?></p>
                    <?php foreach ($pricing as $keyCode => $values) : ?>
                        <?php
                        if ($keyCode == $countryCode) { continue; }
                        ?>
                        <a class="btn btn-link rounded-0 mx-5 btn-minimal" href="<?= base_url($locale . '/pricing/' . $keyCode) ?>">
                            <?php if ('ZZ' == $keyCode) : ?>
                                <i class="bi bi-globe me-3"></i>
                            <?php else: ?>
                                <span class="fi fi-<?= strtolower($keyCode) ?> me-3"></span>
                            <?php endif; ?>
                            <?= lang('Pricing.plan-country.' . $values['slug']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <script src="<?= assets_url('themes/www/js/typeText.js') ?>"></script>
<?php $this->endSection() ?>
