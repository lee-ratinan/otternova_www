<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{

    /**
     * Home page
     * @return string
     */
    public function index(): string
    {
//        $live   = getenv('LIVE');
//        $bypass = $this->request->getGet('dv');
//        if ('live' != $live && '1' != $bypass) {
//            return $this->underConstruction();
//        }
        $locale = $this->request->getLocale();
        $data   = [
            'locale' => $locale,
            'css'    => listTypefaces($locale),
            'slug'   => 'home'
        ];
        return view('home', $data);
    }

    /**
     * Under construction page
     * @return string
     */
    public function underConstruction(): string
    {
        $locale = $this->request->getLocale();
        $data   = [
            'locale' => $locale,
            'css'    => listTypefaces($locale),
        ];
        return view('underConstruction', $data);
    }

    /**
     * Solutions page
     * @return string
     */
    public function solutions(): string
    {
        $locale = $this->request->getLocale();
        $data   = [
            'locale' => $locale,
            'css'    => listTypefaces($locale),
            'slug'   => 'solutions'
        ];
        return view('solutions', $data);
    }

    /**
     * Pricing page
     * @param string $countryCode
     * @return string
     */
    public function pricing(string $countryCode = ''): string
    {
        $locale = $this->request->getLocale();
        $uri    = 'pricing/' . $countryCode;
        // Only allow Thailand pricing for now
        $countryCode = 'TH';
//        if (empty($countryCode)) {
//            $countryCode = 'ZZ';
//            if ('th' == $locale) {
//                $countryCode = 'TH';
//            }
//        }
        $pricing = [
            'ZZ' => [
                'slug'         => 'global',
                'currencyCode' => '<small>US</small>$',
                'iso4217'      => 'USD',
                'free'         => [0, 0],
                'boost'        => [12, 120],
                'velocity'     => [24, 240],
                'quantum'      => [48, 480],
                'nova'         => [-1, -1],
            ],
            'TH' => [
                'slug'         => 'thailand',
                'currencyCode' => '฿',
                'iso4217'      => 'THB',
                'free'         => [0, 0],
                'boost'        => [319, 3190],
                'velocity'     => [649, 6490],
                'quantum'      => [1299, 12990],
//                'nova'         => [-1, -1],
            ]
        ];
        /**
         * Plans shown on the pricing page, in display order.
         *
         * To add, remove or change a plan, edit this array (and the matching
         * 'plans.<slug>' block in app/Language/<locale>/Pricing.php).
         *
         *  - The array key is the slug used to build the language keys
         *    (name, description, features.<feature-key>).
         *  - 'icon'        : Bootstrap Icons name, without the "bi-" prefix
         *  - 'price'       : monthly price (number only; the currency symbol and
         *                    "/month" label come from the language file)
         *  - 'recommended' : true shows the "Recommended" badge and the featured style
         *  - 'features'    : feature keys, in display order. Each one needs a matching
         *                    entry under 'plans.<slug>.features' in the language file.
         *
         * This array can be moved to the controller or a config file and passed in
         * as $plans without changing the markup below.
         */
        $plans   = [
            'boost'    => [
                'icon'        => 'star',
                'price'       => $pricing[$countryCode]['boost'],
                'recommended' => false
            ],
            'velocity' => [
                'icon'        => 'stars',
                'price'       => $pricing[$countryCode]['velocity'],
                'recommended' => true
            ],
            'quantum'  => [
                'icon'        => 'star-fill',
                'price'       => $pricing[$countryCode]['quantum'],
                'recommended' => false
            ],
            'free'     => [
                'icon'        => 'piggy-bank',
                'price'       => $pricing[$countryCode]['free'],
                'recommended' => false
            ],
//            'nova' => [
//                'icon'        => 'fire',
//                'price'       => $pricing[$countryCode]['nova'],
//                'recommended' => false
//            ],
        ];
        $limits  = [
            'keys' => [
                config('Config\PlanLimits')::STORES                  => '<i class="bi bi-shop"></i>',
                config('Config\PlanLimits')::EMPLOYEES               => '<i class="bi bi-people"></i>',
                config('Config\PlanLimits')::PRODUCTS                => '<i class="bi bi-box"></i>',
                config('Config\PlanLimits')::SERVICES                => '<i class="bi bi-hand-thumbs-up"></i>',
                config('Config\PlanLimits')::PRIVATE_SESSION_BOOKING => '<i class="bi bi-person-lock"></i>',
                config('Config\PlanLimits')::SESSION_REGISTRATION    => '<i class="bi bi-pen"></i>',
                config('Config\PlanLimits')::VARIANTS                => '<i class="bi bi-hand-index-thumb"></i>',
                config('Config\PlanLimits')::WEBPAGES                => '<i class="bi bi-file-earmark"></i>',
                config('Config\PlanLimits')::WEB_LANGUAGES           => '<i class="bi bi-translate"></i>',
                config('Config\PlanLimits')::IMAGE_PER_ARTIFACT      => '<i class="bi bi-images"></i>',
                config('Config\PlanLimits')::IMAGE_PER_WEBPAGE       => '<i class="bi bi-images"></i>',
                config('Config\PlanLimits')::AI_CREDIT_TEXT_ATTEMPTS => '<i class="bi bi-cpu-fill bi-ai-gradient"></i>',
                config('Config\PlanLimits')::AI_CREDIT_IMG_ATTEMPTS  => '<i class="bi bi-cpu-fill bi-ai-gradient"></i>',
                config('Config\PlanLimits')::PROMOTION               => '<i class="bi bi-megaphone"></i>',
            ],
            // the AI_CREDIT_* allowances are counted over this many days, rolling; shown in their labels as {0}
            'aiCreditWindowDays' => config('Config\PlanLimits')->aiCreditWindowDays,
            'data' => [
                'free'     => config('Config\PlanLimits')->forPlan('free'),
                'boost'    => config('Config\PlanLimits')->forPlan('boost'),
                'velocity' => config('Config\PlanLimits')->forPlan('velocity'),
                'quantum'  => config('Config\PlanLimits')->forPlan('quantum'),
            ],
        ];
        $data    = [
            'locale'      => $locale,
            'css'         => listTypefaces($locale),
            'countryCode' => $countryCode,
            'slug'        => 'pricing',
            'uri'         => $uri,
            // every /pricing/<anything> shows the same plans for now: search engines should know only /pricing
            'canonicalPath' => 'pricing',
            'pricing'     => $pricing,
            'plans'       => $plans,
            'limits'      => $limits,
        ];
        return view('pricing', $data);
    }

    /**
     * Contact us page
     * @return string
     */
    public function contact(): string
    {
        $locale = $this->request->getLocale();
        $data   = [
            'locale'    => $locale,
            'css'       => listTypefaces($locale),
            'slug'      => 'contact',
            'formToken' => $this->formToken(getenv('CONTACT_FORM_TOKEN_URL')),
        ] + $this->helpFinder($locale);
        return view('contact', $data);
    }

    /**
     * The common questions of the contact page's "find a quick answer" box: the key of each question's text in
     * Contact.help.questions, and the help page that answers it
     */
    private const HELP_QUESTIONS = [
        'pricing'    => ['plans-and-billing', 'choose-a-plan'],
        'activation' => ['getting-started', 'create-your-account'],
        'staff'      => ['employees', 'invite-employees'],
        'payments'   => ['business', 'payment-methods'],
        'refund'     => ['sales', 'payments-and-refunds'],
        'booking'    => ['sales', 'changing-bookings'],
    ];

    /**
     * What the contact page's "find a quick answer" box needs: the help pages to search (with their links), the
     * help sections as topics, and the common questions whose page exists
     * @param string $locale
     * @return array{helpIndex: list<array>, helpTopics: list<array{slug: string, title: string}>, helpQuestions: list<array{text: string, url: string}>}
     */
    private function helpFinder(string $locale): array
    {
        $repo  = service('helpRepository');
        $index = array_map(static fn (array $entry) => $entry + ['url' => Help::url($locale, $entry['section'], $entry['page'])], $repo->searchIndex($locale));
        $questions = [];
        foreach (self::HELP_QUESTIONS as $key => [$section, $page]) {
            if ($repo->find($locale, $section, $page) !== null) {
                $questions[] = ['text' => lang('Contact.help.questions.' . $key), 'url' => Help::url($locale, $section, $page)];
            }
        }
        return [
            'helpIndex'     => $index,
            'helpTopics'    => array_map(static fn (array $s) => ['slug' => $s['slug'], 'title' => $s['title']], $repo->navigation($locale)),
            'helpQuestions' => $questions,
        ];
    }

    /**
     * Notify me page: leave an email address to hear when sign-ups open
     * @return string
     */
    public function notifyMe(): string
    {
        $locale = $this->request->getLocale();
        $data   = [
            'locale'    => $locale,
            'css'       => listTypefaces($locale),
            'slug'      => 'notify-me',
            'formToken' => $this->formToken(getenv('LINK_INTERNAL_API') . 'v1/notify-me-token'),
        ];
        return view('notifyMe', $data);
    }

    /**
     * A single-use token from the API for one submission of a form; '' when the API cannot be reached,
     * in which case the submission is refused by the API and the visitor is asked to reload the page.
     * The API refuses a token sent back within a few seconds, so it is fetched when the form is shown.
     * @param string $url
     * @return string
     */
    private function formToken(string $url): string
    {
        try {
            $response = service('curlrequest')->get($url, [
                'timeout'     => 5,
                'http_errors' => false,
                'headers'     => ['Accept' => 'application/json'],
            ]);
            $body = json_decode($response->getBody(), true);
            if ($response->getStatusCode() === 200 && is_string($body['data']['form_token'] ?? null)) {
                return $body['data']['form_token'];
            }
            log_message('error', 'Form token not issued: HTTP ' . $response->getStatusCode());
        } catch (\Exception $e) {
            log_message('error', 'Form token not issued: ' . $e->getMessage());
        }
        return '';
    }

    /**
     * About us page
     * @return string
     */
    public function aboutUs(): string
    {
        /**
         * Team members shown in the carousel.
         *
         * To add or remove a member, edit this array (and add/remove the matching
         * 'team.members.<slug>' block in app/Language/<locale>/AboutUs.php).
         *
         *  - The array key is the slug used to build the language keys
         *    (name, role, bio).
         *  - 'image'   : file name inside assets/img/person/
         *  - 'socials' : optional. Bootstrap Icons name => URL. Falls back to
         *                $defaultSocials. Entries with an empty URL are not rendered.
         *
         * This array can be moved to the controller or a config file and passed in
         * as $teamMembers without changing the markup below.
         */
        $locale = $this->request->getLocale();
        $data   = [
            'locale'         => $locale,
            'css'            => listTypefaces($locale),
            'slug'           => 'about-us',
            'defaultSocials' => [],
            'teamMembers'    => [
                'eikin' => [
                    'image'   => 'leadership-eikin.webp',
                    'socials' => [
                        'linkedin'  => 'https://www.linkedin.com/in/ratinanlee',
                        'instagram' => 'https://www.instagram.com/ratinanlee/', 'globe' => 'https://lee.ratinan.com'
                    ]
                ],
                'jate'  => [
                    'image' => 'leadership-jate.webp'
                ],
                'fauzi' => [
                    'image' => 'leadership-fauzi.webp'
                ],
                'tat'   => [
                    'image' => 'leadership-tat.webp'
                ]
            ]
        ];
        return view('aboutUs', $data);
    }

    /**
     * Locale page
     * @return string
     */
    public function locale(): string
    {
        $locale = $this->request->getLocale();
        $data   = [
            'locale'    => $locale,
            'css'    => listTypefaces($locale),
            'slug'      => 'locale',
            'countries' => listLanguagesByCountry()
        ];
        return view('locale', $data);
    }

    /**
     * Terms of Service page: the version in effect, or the earlier one named by $label (/terms-of-service/v/2025-12-01)
     * @param string $label
     * @return string
     */
    public function termsOfService(string $label = ''): string
    {
        return $this->legalPage('T', 'terms-of-service', $label);
    }

    /**
     * Privacy policy page: the version in effect, or the earlier one named by $label
     * @param string $label
     * @return string
     */
    public function privacyPolicy(string $label = ''): string
    {
        return $this->legalPage('P', 'privacy-policy', $label);
    }

    /**
     * A Terms of Service or Privacy Policy page from LINK_INTERNAL_API v1/legal/document: one version, in the
     * visitor's language where it has one, with links to every version that was in effect. When the API cannot be
     * reached, the current page falls back to the copy in Views/docs (which may be out of date); an earlier version
     * then, or a label the API does not know, is not found.
     * @param string $type  T or P
     * @param string $slug  terms-of-service or privacy-policy
     * @param string $label '' for the version in effect
     * @return string
     */
    private function legalPage(string $type, string $slug, string $label): string
    {
        $locale = $this->request->getLocale();
        $data   = [
            'locale' => $locale,
            'css'    => listTypefaces($locale),
            'slug'   => $slug,
            'document' => null,
            'versions' => [],
            'fallback' => null,
            // an earlier version stays readable, but only the version in effect should be found in search
            'robots'   => $label !== '' ? 'noindex, follow' : null,
        ];
        try {
            $response = service('curlrequest')->get(getenv('LINK_INTERNAL_API') . 'v1/legal/document', [
                'query'       => array_filter(['type' => $type, 'label' => $label], 'strlen'),
                'timeout'     => 5,
                'http_errors' => false,
                'headers'     => ['Accept' => 'application/json', 'Accept-Language' => $locale],
            ]);
            $status = $response->getStatusCode();
            $body   = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            log_message('error', 'Legal document not loaded: ' . $e->getMessage());
            $status = 0;
            $body   = null;
        }
        if ($status === 200 && is_array($body['data']['document'] ?? null)) {
            $data['document'] = $body['data']['document'];
            $data['versions'] = (array) ($body['data']['versions'] ?? []);
            return view('legalDocument', $data);
        }
        if ($status !== 404) {
            log_message('error', 'Legal document not loaded: HTTP ' . $status);
        }
        if ($label !== '') {
            throw PageNotFoundException::forPageNotFound();
        }
        $data['fallback'] = $this->legalFallback($slug, $locale);
        return view('legalDocument', $data);
    }

    /**
     * The copy of a document kept with the site, for when the API cannot be reached: the visitor's language, else English
     * @param string $slug
     * @param string $locale
     * @return string Markdown
     */
    private function legalFallback(string $slug, string $locale): string
    {
        $name = 'terms-of-service' === $slug ? 'generic-terms-' : 'generic-privacy-policy-';
        foreach ([strtolower($locale), 'en-us'] as $candidate) {
            $file = APPPATH . 'Views/docs/' . $name . $candidate . '.md';
            if (is_file($file)) {
                return (string) file_get_contents($file);
            }
        }
        return '';
    }

    /**
     * Every page in every language, each with its translations (hreflang) so search engines link them up.
     * Only one address per page: not / (the same as /home) nor /pricing/TH (the same as /pricing).
     * @return ResponseInterface
     */
    public function siteMap(): ResponseInterface
    {
        $languages  = listSupportedLanguages();
        $main_pages = [
            ['home', '2026-10-28', 'monthly', '1.0'],
            ['solutions', '2026-10-28', 'monthly', '0.9'],
            ['pricing', '2026-10-28', 'monthly', '0.9'],
            ['contact', '2026-10-28', 'monthly', '0.8'],
            ['notify-me', '2026-12-11', 'monthly', '0.8'],
            ['about-us', '2026-10-28', 'monthly', '0.8'],
            ['locale', '2026-10-28', 'monthly', '0.7'],
            ['terms-of-service', '2026-10-28', 'monthly', '0.5'],
            ['privacy-policy', '2026-10-28', 'monthly', '0.5'],
            ['help', null, 'weekly', '0.7'],
            ['blog', null, 'weekly', '0.7'],
        ];
        // help sections and articles: the same addresses in every language (an untranslated one shows the English copy)
        foreach (service('helpRepository')->navigation(config('App')->defaultLocale) as $section) {
            $main_pages[] = ['help/' . $section['slug'], null, 'weekly', '0.6'];
            foreach ($section['pages'] as $page) {
                $main_pages[] = ['help/' . $section['slug'] . '/' . $page['slug'], null, 'weekly', '0.6'];
            }
        }
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';
        foreach ($main_pages as [$path, $lastmod, $changefreq, $priority]) {
            $alternates = '';
            foreach ($languages as $lang => $value) {
                $alternates .= '<xhtml:link rel="alternate" hreflang="' . esc($lang) . '" href="' . esc(base_url($lang . '/' . $path)) . '"/>';
            }
            $alternates .= '<xhtml:link rel="alternate" hreflang="x-default" href="' . esc(base_url($path)) . '"/>';
            foreach ($languages as $lang => $value) {
                $xml .= '<url><loc>' . esc(base_url($lang . '/' . $path)) . '</loc>'
                    . ($lastmod !== null ? '<lastmod>' . $lastmod . '</lastmod>' : '')
                    . '<changefreq>' . $changefreq . '</changefreq><priority>' . $priority . '</priority>'
                    . $alternates . '</url>';
            }
        }
        $xml .= '</urlset>';
        return $this->response->setXML($xml);
    }

    /**
     * Submit contact form to the API (POST /v1/contact), which stores it and runs the spam and bot checks
     * @return ResponseInterface
     */
    public function submitContactForm(): ResponseInterface
    {
        $locale = (string) $this->request->getPost('locale');
        if (in_array($locale, config('App')->supportedLocales, true)) {
            $this->request->setLocale($locale);
        }
        $subject = (string) $this->request->getPost('subject');
        if (in_array($subject, ['general', 'technical', 'sales'], true)) {
            $subject = lang('Contact.form.subject-options.' . $subject);
        }
        $payload = [
            'name'       => (string) $this->request->getPost('name'),
            'email'      => (string) $this->request->getPost('email'),
            'phone'      => (string) $this->request->getPost('phone'),
            'subject'    => $subject,
            'message'    => (string) $this->request->getPost('message'),
            'locale'     => $locale,
            'form_token' => (string) $this->request->getPost('form_token'),
            'website'    => (string) $this->request->getPost('website'), // the honeypot; the API decides what to do
        ];
        return $this->submitToApi(getenv('CONTACT_FORM_SUBMISSION_URL'), $payload, lang('Contact.form.error'));
    }

    /**
     * Submit the notify-me form to the API (POST /v1/notify-me), which stores the email address and runs the bot checks
     * @return ResponseInterface
     */
    public function submitNotifyMe(): ResponseInterface
    {
        $locale = (string) $this->request->getPost('locale');
        if (in_array($locale, config('App')->supportedLocales, true)) {
            $this->request->setLocale($locale);
        }
        $payload = [
            'email'      => (string) $this->request->getPost('email'),
            'purpose'    => '2027-launch', // one of the API's Config\NotifyMe::$purposes
            'locale'     => $locale,
            'form_token' => (string) $this->request->getPost('form_token'),
            'website'    => (string) $this->request->getPost('website'), // the honeypot; the API decides what to do
        ];
        return $this->submitToApi(getenv('LINK_INTERNAL_API') . 'v1/notify-me', $payload, lang('NotifyMe.error'));
    }

    /**
     * Send a form to the API. Answers 'OK' on success, otherwise the message to show, as
     * assets/vendor/php-email-form/validate.js expects.
     * @param string $url
     * @param array  $payload
     * @param string $error The message when the API cannot be reached or fails
     * @return ResponseInterface
     */
    private function submitToApi(string $url, array $payload, string $error): ResponseInterface
    {
        try {
            $response = service('curlrequest')->post($url, [
                'json'        => $payload,
                'timeout'     => 10,
                'http_errors' => false,
                'headers'     => [
                    'Accept'          => 'application/json',
                    'Accept-Language' => $payload['locale'], // the language of the API's messages
                    // the API counts messages per visitor, so it needs the visitor's address, not this server's;
                    // it trusts this header only from the addresses in its PROXY_IPS
                    'X-Forwarded-For' => $this->request->getIPAddress(),
                    'User-Agent'      => (string) $this->request->getUserAgent(),
                ],
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Form not sent to the API: ' . $e->getMessage());
            return $this->response->setBody($error);
        }
        $status = $response->getStatusCode();
        if ($status === 201) {
            return $this->response->setBody('OK');
        }
        $body = json_decode($response->getBody(), true);
        if ($status >= 500 || ! is_array($body)) {
            log_message('error', "Form refused by the API: HTTP $status");
            return $this->response->setBody($error);
        }
        // 400 (form expired), 422 (fields to fix) or 429 (too many): the API's message is meant for the visitor
        $lines = array_merge([$body['message'] ?? $error], array_values($body['errors'] ?? []));
        return $this->response->setBody(esc(implode(' ', $lines)));
    }

    /**
     * Not found page
     * @return ResponseInterface|string
     */
    public function show404(): ResponseInterface|string
    {
        // getMethod() is upper case since CodeIgniter 4.5; setJSON() encodes the array itself
        if ('POST' === strtoupper($this->request->getMethod())) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 404, 'message' => 'Page not found.']);
        }
        // Work the locale out again: the {locale} routes also match an unknown first segment (e.g. /typo),
        // which resets the request to the default locale. The URL's locale wins, then the browser's language.
        $supported = config('App')->supportedLocales;
        $segment   = explode('/', trim($this->request->getPath(), '/'))[0];
        $locale    = in_array($segment, $supported, true) ? $segment : $this->request->negotiate('language', $supported);
        $this->request->setLocale($locale);
        service('language')->setLocale($locale); // may already be loaded with the previous locale
        $data   = [
            'locale' => $locale,
            'css'    => listTypefaces($locale),
        ];
        return view('_404', $data);
    }
}
