<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class RateLimitFilter implements FilterInterface
{
    /**
     * @param array|null $arguments
     *
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        if (strtolower($request->getMethod()) === 'get') {
            return;
        }

        $throttler = Services::throttler();

        // Limit to 5 requests per minute per IP address
        if ($throttler->check(md5($request->getIPAddress()), 5, MINUTE) === false) {
            return Services::response()
                ->setStatusCode(429)
                ->setBody('Terlalu banyak permintaan. Silakan coba lagi dalam satu menit.');
        }
    }

    /**
     * @param array|null $arguments
     *
     * @return mixed
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action needed after
    }
}
