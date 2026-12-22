<?php

namespace App\Libraries;

use Config\Services;

class Turnstile
{
    protected $config;
    protected $client;

    public function __construct()
    {
        $this->config = config('Turnstile');
        $this->client = Services::curlrequest();
    }

    /**
     * Verify Cloudflare Turnstile token
     *
     * @param string $token The cf-turnstile-response token from frontend
     * @return bool True if verification succeeded, false otherwise
     */
    public function verify(string $token): bool
    {
        if (empty($token)) {
            return false;
        }

        if (empty($this->config->secretKey) || $this->config->secretKey === 'YOUR_TURNSTILE_SECRET_KEY') {
            log_message('warning', 'Turnstile: Secret key not configured');
            return false;
        }

        try {
            $response = $this->client->post($this->config->verifyUrl, [
                'form_params' => [
                    'secret' => $this->config->secretKey,
                    'response' => $token,
                    'remoteip' => Services::request()->getIPAddress()
                ],
                'http_errors' => false
            ]);

            $result = json_decode($response->getBody(), true);

            if (isset($result['success']) && $result['success'] === true) {
                return true;
            }

            // Log error codes if present
            if (isset($result['error-codes'])) {
                log_message('warning', 'Turnstile verification failed: ' . implode(', ', $result['error-codes']));
            }

            return false;
        } catch (\Exception $e) {
            log_message('error', 'Turnstile verification exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get the site key for frontend widget
     *
     * @return string
     */
    public function getSiteKey(): string
    {
        return $this->config->siteKey ?? '';
    }

    /**
     * Check if Turnstile is configured
     *
     * @return bool
     */
    public function isConfigured(): bool
    {
        $siteKey = (string) ($this->config->siteKey ?? '');
        $secretKey = (string) ($this->config->secretKey ?? '');

        if ($siteKey === '' || $secretKey === '') {
            return false;
        }

        if (str_starts_with($siteKey, '1x000') || $siteKey === 'YOUR_TURNSTILE_SITE_KEY') {
            return false;
        }

        if (str_starts_with($secretKey, '1x000') || $secretKey === 'YOUR_TURNSTILE_SECRET_KEY') {
            return false;
        }

        return true;
    }
}
