<?php

namespace App\Filters;

use App\Libraries\JWTHandler;
use App\Models\Login_m;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class NoAuthMiddleware implements FilterInterface
{
    protected JWTHandler $jwtHandler;

    public function __construct()
    {
        $this->jwtHandler = new JWTHandler();
    }

    public function before(RequestInterface $request, $arguments = null)
    {
        $token = $this->extractToken($request);

        if ($token) {
            try {
                $decoded = $this->jwtHandler->decodeToken($token);

                if ($decoded && ($decoded->type ?? '') === 'access') {
                    $userId = $decoded->data->id ?? null;
                    $authSso = $decoded->data->auth_sso ?? null;

                    if ($userId && $authSso) {
                        $userModel = new Login_m();
                        $user = $userModel->find($userId);

                        // ✅ VALIDASI SSO SESSION
                        if ($user && ($user['auth_sso'] ?? null) === $authSso) {
                            if ($this->isAjaxJson($request)) {
                                return Services::response()
                                    ->setJSON(['message' => 'Anda sudah login'])
                                    ->setStatusCode(ResponseInterface::HTTP_FORBIDDEN);
                            }

                            return redirect()->to('/');
                        }
                    }
                }
            } catch (\Throwable $e) {
                // token rusak → biarkan ke login
            }
        }

        // ✅ belum login → boleh akses login page
        return;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}

    // =========================
    // HELPERS
    // =========================

    private function extractToken(RequestInterface $request): ?string
    {
        $auth = $request->getHeaderLine('Authorization');

        if (!empty($auth) && preg_match('/Bearer\s+(\S+)/i', $auth, $m)) {
            return $m[1];
        }

        return $request->getCookie('sso_access_token');  // ✅ jangan pakai $_COOKIE
    }

    private function isAjaxJson(RequestInterface $request): bool
    {
        return stripos($request->getHeaderLine('Accept'), 'json') !== false ||
            $request->isAJAX();
    }
}
