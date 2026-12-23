<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class CorsFilter implements FilterInterface
{
    /**
     * Pakai host-based whitelist agar tidak sensitif terhadap scheme/trailing slash.
     */
    private array $allowedHosts = [
        'prima.umpo.ac.id',
        'pusda.umpo.ac.id',
        'sirip.alifhr.fun',
        'semar.umpo.ac.id',
        'semar-app.umpo.ac.id',
        'semar-api.umpo.ac.id',
    ];

    private function extractHostFromOrigin(?string $origin): ?string
    {
        if (!$origin)
            return null;

        $parts = parse_url($origin);
        if (!$parts || empty($parts['host']))
            return null;

        $host = strtolower($parts['host']);
        $port = $parts['port'] ?? null;

        return $port ? ($host . ':' . $port) : $host;
    }

    private function logCors(
        LoggerInterface $logger,
        RequestInterface $request,
        string $stage,
        array $extra = []
    ): void {
        // Aman untuk log: jangan log password/token.
        $origin = $request->getHeaderLine('Origin');
        $host = $this->extractHostFromOrigin($origin);

        $data = array_merge([
            'stage' => $stage,  // before/after
            'method' => strtoupper($request->getMethod()),
            'path' => (string) $request->getUri()->getPath(),
            'origin' => $origin ?: '(empty)',
            'origin_host' => $host ?: '(unparseable/empty)',
            'host_allowed' => ($host && in_array($host, $this->allowedHosts, true)) ? 'yes' : 'no',
        ], $extra);

        // JSON biar gampang dibaca di log
        $logger->info('[CORS] ' . json_encode($data, JSON_UNESCAPED_SLASHES));
    }

    public function before(RequestInterface $request, $arguments = null)
    {
        /** @var LoggerInterface $logger */
        $logger = service('logger');

        $this->logCors($logger, $request, 'before');

        $origin = $request->getHeaderLine('Origin');
        $originHost = $this->extractHostFromOrigin($origin);

        // Handle preflight
        if (strtoupper($request->getMethod()) === 'OPTIONS') {
            $response = service('response');

            $allowed = $originHost && in_array($originHost, $this->allowedHosts, true);

            $this->logCors($logger, $request, 'before_options', [
                'preflight' => 'yes',
                'allowed' => $allowed ? 'yes' : 'no',
            ]);

            if ($allowed) {
                $response->setHeader('Access-Control-Allow-Origin', $origin);
                $response->setHeader('Vary', 'Origin');
                $response->setHeader('Access-Control-Allow-Credentials', 'true');
                $response->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
                $response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
                $response->setHeader('Access-Control-Max-Age', '86400');
            }

            // Biar gampang cek dari Network tab
            $response->setHeader('X-Debug-Cors', 'hit-before-options');

            return $response->setStatusCode(204);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        /** @var \Psr\Log\LoggerInterface $logger */
        $logger = service('logger');

        $method = strtoupper($request->getMethod());
        $path = (string) $request->getUri()->getPath();

        $origin = $request->getHeaderLine('Origin');
        $originHost = $this->extractHostFromOrigin($origin);

        $allowed = ($originHost && in_array($originHost, $this->allowedHosts, true));

        // 1) LOG ke writable/logs
        $logger->info('[CORS] ' . json_encode([
            'stage' => 'after',
            'method' => $method,
            'path' => $path,
            'status' => $response->getStatusCode(),
            'origin' => $origin ?: '(empty)',
            'origin_host' => $originHost ?: '(unparseable/empty)',
            'host_allowed' => $allowed ? 'yes' : 'no',
        ], JSON_UNESCAPED_SLASHES));

        // 2) Header debug (untuk cek cepat di DevTools -> Network)
        $response->setHeader('X-Debug-Cors', 'hit-after');
        $response->setHeader('X-Debug-Origin', $origin ?: '(empty)');
        $response->setHeader('X-Debug-Origin-Host', $originHost ?: '(empty)');
        $response->setHeader('X-Debug-Origin-Allowed', $allowed ? 'yes' : 'no');

        // 3) Pasang header CORS kalau origin diizinkan
        if ($allowed) {
            $response->setHeader('Access-Control-Allow-Origin', $origin);
            $response->setHeader('Vary', 'Origin');
            $response->setHeader('Access-Control-Allow-Credentials', 'true');
            $response->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
            $response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
        }

        return $response;
    }
}
