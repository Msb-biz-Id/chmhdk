<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Turnstile extends BaseConfig
{
    /**
     * Cloudflare Turnstile enabled switch (from .env: turnstile.enabled)
     * true  = Turnstile verification active
     * false = Turnstile disabled (widget hidden, verification skipped)
     */
    public bool $enabled = false;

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

        $enabled = env('turnstile.enabled', false);
        $this->enabled = filter_var($enabled, FILTER_VALIDATE_BOOLEAN);

        $this->siteKey = (string) env('turnstile.siteKey', '');
        $this->secretKey = (string) env('turnstile.secretKey', '');
        $this->verifyUrl = (string) env('turnstile.verifyUrl', $this->verifyUrl);
    }
}
