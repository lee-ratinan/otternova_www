<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Stores the default settings for the ContentSecurityPolicy, if you
 * choose to use it. The values here will be read in and set as defaults
 * for the site. If needed, they can be overridden on a page-by-page basis.
 *
 * Suggested reference for explanations:
 *
 * @see https://www.html5rocks.com/en/tutorials/security/content-security-policy/
 */
class ContentSecurityPolicy extends BaseConfig
{
    // -------------------------------------------------------------------------
    // Broadbrush CSP management
    // -------------------------------------------------------------------------

    /**
     * Default CSP report context
     */
    public bool $reportOnly = false;

    /**
     * Specifies a URL where a browser will send reports
     * when a content security policy is violated.
     */
    public ?string $reportURI = null;

    /**
     * Specifies a reporting endpoint to which violation reports ought to be sent.
     */
    public ?string $reportTo = null;

    /**
     * Instructs user agents to rewrite URL schemes, changing
     * HTTP to HTTPS. This directive is for websites with
     * large numbers of old URLs that need to be rewritten.
     */
    public bool $upgradeInsecureRequests = false;

    // -------------------------------------------------------------------------
    // CSP DIRECTIVES SETTINGS
    // NOTE: once you set a policy to 'none', it cannot be further restricted
    // -------------------------------------------------------------------------

    /**
     * Will default to `'self'` if not overridden
     *
     * @var list<string>|string|null
     */
    public $defaultSrc;

    /**
     * Lists allowed scripts' URLs.
     *
     * @var list<string>|string
     */
    public $scriptSrc = 'self';

    /**
     * Specifies valid sources for JavaScript <script> elements.
     *
     * @var list<string>|string
     */
    public array|string $scriptSrcElem = 'self';

    /**
     * Specifies valid sources for JavaScript inline event
     * handlers and JavaScript URLs.
     *
     * @var list<string>|string
     */
    public array|string $scriptSrcAttr = 'self';

    /**
     * Lists allowed stylesheets' URLs.
     *
     * @var list<string>|string
     */
    public $styleSrc = 'self';

    /**
     * Specifies valid sources for stylesheets <link> elements.
     *
     * @var list<string>|string
     */
    public array|string $styleSrcElem = 'self';

    /**
     * Specifies valid sources for stylesheets inline
     * style attributes and `<style>` elements.
     *
     * @var list<string>|string
     */
    public array|string $styleSrcAttr = 'self';

    /**
     * Defines the origins from which images can be loaded.
     *
     * @var list<string>|string
     */
    public $imageSrc = 'self';

    /**
     * Restricts the URLs that can appear in a page's `<base>` element.
     *
     * Will default to self if not overridden
     *
     * @var list<string>|string|null
     */
    public $baseURI;

    /**
     * Lists the URLs for workers and embedded frame contents
     *
     * @var list<string>|string
     */
    public $childSrc = 'self';

    /**
     * Limits the origins that you can connect to (via XHR,
     * WebSockets, and EventSource).
     *
     * @var list<string>|string
     */
    public $connectSrc = 'self';

    /**
     * Specifies the origins that can serve web fonts.
     *
     * @var list<string>|string
     */
    public $fontSrc;

    /**
     * Lists valid endpoints for submission from `<form>` tags.
     *
     * @var list<string>|string
     */
    public $formAction = 'self';

    /**
     * Specifies the sources that can embed the current page.
     * This directive applies to `<frame>`, `<iframe>`, `<embed>`,
     * and `<applet>` tags. This directive can't be used in
     * `<meta>` tags and applies only to non-HTML resources.
     *
     * @var list<string>|string|null
     */
    public $frameAncestors;

    /**
     * The frame-src directive restricts the URLs which may
     * be loaded into nested browsing contexts.
     *
     * @var list<string>|string|null
     */
    public $frameSrc;

    /**
     * Restricts the origins allowed to deliver video and audio.
     *
     * @var list<string>|string|null
     */
    public $mediaSrc;

    /**
     * Allows control over Flash and other plugins.
     *
     * @var list<string>|string
     */
    public $objectSrc = 'self';

    /**
     * @var list<string>|string|null
     */
    public $manifestSrc;

    /**
     * @var list<string>|string
     */
    public array|string $workerSrc = [];

    /**
     * Limits the kinds of plugins a page may invoke.
     *
     * @var list<string>|string|null
     */
    public $pluginTypes;

    /**
     * List of actions allowed.
     *
     * @var list<string>|string|null
     */
    public $sandbox;

    /**
     * Nonce placeholder for style tags.
     */
    public string $styleNonceTag = '{csp-style-nonce}';

    /**
     * Nonce placeholder for script tags.
     */
    public string $scriptNonceTag = '{csp-script-nonce}';

    /**
     * Replace nonce tag automatically?
     */
    public bool $autoNonce = true;

    /**
     * The policy of every page. The origins of the assets server (LINK_ASSETS) and the API (LINK_API: the visitor
     * tracker and where it reports) come from .env, so the same policy works locally and in production.
     *
     * Scripts: only files from this site, the assets server and the API, and inline <script> tags that carry this
     * response's nonce (csp_script_nonce()). No inline event handlers (onclick=…), no eval.
     * Styles: inline styles stay allowed ('unsafe-inline'): the pages use style="" attributes and <style> blocks.
     */
    public function __construct()
    {
        parent::__construct();

        $assets = self::origin(getenv('LINK_ASSETS'));
        $api    = self::origin(getenv('LINK_API'));
        $blog   = self::origin(getenv('LINK_BLOG')); // the pictures and videos in blog posts
        $own    = static fn (array $sources): array => array_values(array_unique(array_filter($sources)));

        $this->defaultSrc     = 'self';
        $this->scriptSrc      = $own(['self', $assets, $api]);
        $this->scriptSrcElem  = []; // falls back to script-src, which gets the nonce
        $this->scriptSrcAttr  = 'none';
        $this->styleSrc       = $own(['self', $assets, 'https://fonts.googleapis.com', 'unsafe-inline']);
        $this->styleSrcElem   = []; // falls back to style-src
        $this->styleSrcAttr   = [];
        $this->imageSrc       = $own(['self', $assets, $blog, 'data:']);
        $this->fontSrc        = $own(['self', $assets, 'https://fonts.gstatic.com', 'data:']);
        // the assets server too: DevTools fetches the vendor scripts' source maps (*.js.map) from it
        $this->connectSrc     = $own(['self', $assets, $api]);
        $this->mediaSrc       = $own(['self', $assets, $blog]);
        $this->frameSrc       = ['https://www.youtube.com', 'https://www.youtube-nocookie.com']; // the demo video (GLightbox)
        $this->childSrc       = 'self';
        $this->workerSrc      = [];
        $this->objectSrc      = 'none';
        $this->baseURI        = 'self';
        $this->formAction     = 'self';
        $this->frameAncestors = 'self';
        // with HTTPS forced, a stray http:// address in content is fetched over HTTPS instead of being blocked
        $this->upgradeInsecureRequests = config(App::class)->forceGlobalSecureRequests;
    }

    /**
     * scheme://host[:port] of a URL, or null
     */
    private static function origin(string|false $url): ?string
    {
        $parts = parse_url((string) $url);
        if (! isset($parts['scheme'], $parts['host'])) {
            return null;
        }
        return $parts['scheme'] . '://' . $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '');
    }
}
