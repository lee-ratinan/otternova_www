<?php

namespace App\Filters;

use CodeIgniter\Filters\SecureHeaders as BaseSecureHeaders;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\App;

/**
 * CodeIgniter's secure headers, with:
 *  - Referrer-Policy strict-origin-when-cross-origin: the client and marketplace sites (and any other https site)
 *    see https://www.otternova.com/ as where the visitor came from; the full address stays on this site, and
 *    nothing is sent to an http site
 *  - Strict-Transport-Security on https answers when HTTPS is forced: browsers then use https by themselves for a
 *    year. Not includeSubDomains: that would bind every *.otternova.com host too.
 */
class SecureHeaders extends BaseSecureHeaders
{
    public const HSTS_MAX_AGE = 31_536_000;

    public function __construct()
    {
        $this->headers['Referrer-Policy'] = 'strict-origin-when-cross-origin';
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        parent::after($request, $response, $arguments);
        if (config(App::class)->forceGlobalSecureRequests && $request->isSecure()) {
            $response->setHeader('Strict-Transport-Security', 'max-age=' . self::HSTS_MAX_AGE);
        }
    }
}
