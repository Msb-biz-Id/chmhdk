<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Custom CSP Filter — Rocket Loader Compatible
 *
 * Sets Content-Security-Policy headers WITHOUT nonces, ensuring
 * 'unsafe-inline' is respected by browsers. This is required because:
 *
 * 1. CI4's built-in CSP always injects nonces into headers
 * 2. Per CSP Level 2 spec, browsers IGNORE 'unsafe-inline' when nonces are present
 * 3. Cloudflare Rocket Loader rewrites <script> tags, stripping any nonces
 *
 * Result: All inline scripts/styles would be blocked. This filter solves it.
 */
class CspFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // CSP is applied on response (after)
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // ---------------------------------------------------------
        // Script Sources
        // ---------------------------------------------------------
        $scriptSrc = [
            "'self'",
            "'unsafe-inline'",
                        "https://challenges.cloudflare.com",
            "https://static.cloudflareinsights.com",
            "https://ajax.cloudflare.com",
            "https://*.cloudflare.com", // Wildcard for other CF services
        ];

        // ---------------------------------------------------------
        // Style Sources
        // ---------------------------------------------------------
        $styleSrc = [
            "'self'",
            "'unsafe-inline'",
                    ];

        // ---------------------------------------------------------
        // Other Sources
        // ---------------------------------------------------------
        $imageSrc   = ["'self'", "data:", "https:"];
        $fontSrc    = ["'self'", "data:"];
        $connectSrc = [
            "'self'", 
            "https://challenges.cloudflare.com", 
            "https://cloudflareinsights.com",
            "https://*.cloudflare.com",
            "https://*.cloudflareinsights.com"
        ];
        $frameSrc   = ["'self'", "https://challenges.cloudflare.com"];
        $childSrc   = ["'self'", "https://challenges.cloudflare.com"];

        // ---------------------------------------------------------
        // Build CSP Header
        // ---------------------------------------------------------
        $directives = [
            'default-src'   => "'self'",
            'script-src'    => implode(' ', $scriptSrc),
            'style-src'     => implode(' ', $styleSrc),
            'img-src'       => implode(' ', $imageSrc),
            'font-src'      => implode(' ', $fontSrc),
            'connect-src'   => implode(' ', $connectSrc),
            'frame-src'     => implode(' ', $frameSrc),
            'child-src'     => implode(' ', $childSrc),
            'form-action'   => "'self'",
            'frame-ancestors' => "'self'",
            'object-src'    => "'none'",
            'base-uri'      => "'self'",
            'manifest-src'  => "'self'",
            'upgrade-insecure-requests' => '',
        ];

        $cspParts = [];
        foreach ($directives as $directive => $value) {
            $cspParts[] = $value ? "{$directive} {$value}" : $directive;
        }

        $csp = implode('; ', $cspParts);

        // Standard Security Headers (Moved from SecureHeaders to avoid duplication)
        $response->setHeader('Content-Security-Policy', $csp);
        $response->setHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->setHeader('X-Content-Type-Options', 'nosniff');
        $response->setHeader('X-XSS-Protection', '1; mode=block');
        $response->setHeader('Referrer-Policy', 'no-referrer-when-downgrade');

        return $response;
    }
}
