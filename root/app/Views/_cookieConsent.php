<?php
/**
 * The cookie notice and the visitor tracker, included by _layout.
 *
 * The visitor's answer is kept in the cookie_consent cookie for a year: 'agree' or 'decline'.
 * The tracker is loaded only after 'agree'; with no answer yet, the notice is shown and nothing is tracked.
 */
$consent    = service('request')->getCookie('cookie_consent');
$trackerUrl = getenv('LINK_API') . 'js/tracker.js';
?>
<?php if ('agree' === $consent): ?>
    <script src="<?= esc($trackerUrl, 'attr') ?>" data-site="www" defer></script>
<?php elseif ('decline' !== $consent): ?>
    <style>
        .cookie-bar { position: fixed; inset: auto 0 0; z-index: 100000; padding: 16px 0; background-color: var(--surface-color); color: var(--default-color); border-top: 1px solid color-mix(in srgb, var(--default-color), transparent 80%); box-shadow: 0 -4px 20px rgba(0, 0, 0, .15); }
        .cookie-bar a { color: inherit; text-decoration: underline; }
        .cookie-bar button { min-width: 110px; padding: 8px 20px; border-radius: 4px; background-color: transparent; }
        .cookie-bar button:focus-visible { outline-offset: 2px; }
        .cookie-bar button.btn-ck-decline { border: 1px solid var(--default-color); color: var(--default-color); }
        .cookie-bar button.btn-ck-decline:hover { background-color: var(--default-color); color: var(--surface-color); }
        .cookie-bar button.btn-ck-decline:focus-visible { outline: 2px solid var(--accent-color); }
        .cookie-bar button.btn-ck-accept { border: 1px solid var(--accent-color); color: var(--accent-color); }
        .cookie-bar button.btn-ck-accept:hover { background-color: var(--accent-color); color: var(--default-color); }
        .cookie-bar button.btn-ck-accept:focus-visible { outline: 2px solid var(--accent-color); }
    </style>
    <section id="cookie-bar" class="cookie-bar" aria-label="<?= lang('Meta.cookie-bar.label') ?>">
        <div class="container d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <p class="mb-0"><?= lang('Meta.cookie-bar.text') ?> <a href="<?= base_url($locale . '/privacy-policy') ?>"><?= lang('Meta.page-title.privacy-policy') ?></a></p>
            <div class="d-flex flex-shrink-0 gap-2">
                <button class="btn-ck-decline" type="button" data-consent="decline"><?= lang('Meta.cookie-bar.decline') ?></button>
                <button class="btn-ck-accept" type="button" data-consent="agree"><?= lang('Meta.cookie-bar.agree') ?></button>
            </div>
        </div>
    </section>
    <script <?= csp_script_nonce() ?>>
        document.getElementById('cookie-bar').addEventListener('click', function (event) {
            const button = event.target.closest('button[data-consent]');
            if (!button) {
                return;
            }
            const consent = button.dataset.consent;
            document.cookie = 'cookie_consent=' + consent + '; max-age=' + 365 * 24 * 60 * 60 + '; path=/; SameSite=Lax';
            this.remove();
            if (consent === 'agree') {
                // Count this page too; the next ones load the tracker by themselves
                const script = document.createElement('script');
                script.src = <?= json_encode($trackerUrl, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) ?>;
                script.dataset.site = 'www';
                document.body.appendChild(script);
                return;
            }
            // Forget the ids the tracker may have stored before this notice existed
            try {
                localStorage.removeItem('otn_vid');
                localStorage.removeItem('otn_sid');
            } catch (e) {
                // storage blocked: nothing is stored
            }
        });
    </script>
<?php endif; ?>
