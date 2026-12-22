<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Turnstile extends BaseConfig
{
    /**
     * Cloudflare Turnstile Site Key (public)
     */
    public string $siteKey = '';

    /**
     * Cloudflare Turnstile Secret Key (private)
     */
    public string $secretKey = '';

    /**
     * Cloudflare Turnstile verification URL
     */
    public string $verifyUrl = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    public function __construct()
    {
        parent::__construct();

        $this->siteKey = env('turnstile.siteKey', $this->siteKey);
        $this->secretKey = env('turnstile.secretKey', $this->secretKey);
    }
}
