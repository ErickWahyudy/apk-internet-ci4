<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class RateLimitFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // =====================================================
        // EXCLUDE ASSET
        // =====================================================

        $path = service('uri')->getPath();

        $exclude = [
            'assets',
            'uploads',
            'favicon.ico'
        ];

        foreach ($exclude as $ex) {
            if (str_starts_with($path, $ex)) {
                return;
            }
        }

        // =====================================================
        // RATE LIMITER
        // =====================================================

        $throttler = Services::throttler();

        $ip = $request->getIPAddress();

        $userAgent = $request->getUserAgent()->getAgentString();

        $key = md5($ip . '|' . $userAgent);

        if ($throttler->check($key, 100, MINUTE) === false) {
            return Services::response()
                ->setStatusCode(429)
                ->setJSON([
                    'status' => false,
                    'message' => 'Too many requests'
                ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
