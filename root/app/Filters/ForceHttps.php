<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\App;

/**
 * Sends a visitor on plain http to the same address on https, when App::$forceGlobalSecureRequests is on.
 *
 * Unlike CodeIgniter's own forcehttps filter this answers 301 (308 for a form post), which search engines treat as
 * the page's lasting address. Behind a proxy or load balancer that ends TLS, list its addresses in App::$proxyIPs
 * (app.proxyIPs in .env): only then is its X-Forwarded-Proto believed, otherwise every request looks like http.
 * HSTS is sent on the https answers, by App\Filters\SecureHeaders.
 */
class ForceHttps implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // a command-line request (spark) has no scheme to change
        if (! config(App::class)->forceGlobalSecureRequests || ! $request instanceof IncomingRequest || $request->isSecure()) {
            return null;
        }
        $status = in_array($request->getMethod(), ['GET', 'HEAD'], true) ? 301 : 308;
        return service('response')->redirect((string) $request->getUri()->withScheme('https'), 'auto', $status);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
