<?php
namespace App\Filters;
use App\Libraries\JWTHandler;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
class JwtMiddleware implements FilterInterface
{
    protected JWTHandler $jwtHandler;
    public function __construct()
    {
        $this->jwtHandler = new JWTHandler();
    }
    public function before(RequestInterface $request, $arguments = null)
    {
        $token = $this->extractToken($request);
        if (!$token) {
            return $this->handleNoToken($request);
        }
        $decoded = $this->jwtHandler->decodeToken($token);
        if (!$decoded || ($decoded->type ?? '') !== 'access') {
            return $this->handleInvalidToken($request, 'Sesi token Anda sudah habis atau tidak valid. Silakan login kembali.');
        }
        $data = $decoded->data ?? null;
        if (!$data || !is_object($data)) {
            return $this->handleInvalidToken($request, 'Token tidak memiliki data pengguna yang valid.');
        }
        $accountType = $data->account_type ?? null;
        $level = $data->level ?? null;
        $allowedAccounts = [
            'admin' => 'Administrator',
            'teknisi' => 'Teknisi',
            'pelanggan' => 'Pelanggan'
        ];
        if (!isset($allowedAccounts[$accountType]) || $allowedAccounts[$accountType] !== $level) {
            return $this->handleInvalidToken($request, 'Tipe akun atau role pada token tidak valid.');
        }
        if ($accountType === 'admin' || $accountType === 'teknisi') {
            if (empty($data->id_pengguna) || empty($data->username)) {
                return $this->handleInvalidToken($request, 'Data pengguna pada token tidak lengkap.');
            }
        } elseif ($accountType === 'pelanggan') {
            if (empty($data->id_pelanggan)) {
                return $this->handleInvalidToken($request, 'Data pelanggan pada token tidak lengkap.');
            }
        }
        $sessionData = [
            'logged_in' => true,
            'account_type' => $accountType,
            'level' => $level,
            'roles' => [$level],
            'status_akun' => 'Aktif',
            'jwt_exp' => isset($decoded->exp) ? (int) $decoded->exp : null
        ];
        if ($accountType === 'pelanggan') {
            $sessionData['id_pelanggan'] = $data->id_pelanggan;
            $sessionData['id'] = $data->id_pelanggan;
            $sessionData['nama'] = $data->nama ?? '';
            $sessionData['first_name'] = $data->nama ?? '';
            $sessionData['email'] = $data->email ?? '';
            $sessionData['no_hp'] = $data->no_hp ?? '';
            $sessionData['user_id'] = 'PLG|' . (string) $data->id_pelanggan;
        } else {
            $sessionData['id_pengguna'] = $data->id_pengguna;
            $sessionData['id'] = $data->id_pengguna;
            $sessionData['username'] = $data->username;
            $sessionData['nama'] = $data->nama ?? '';
            $sessionData['first_name'] = $data->nama ?? '';
            $sessionData['user_id'] = 'USR|' . (string) $data->id_pengguna;
        }
        session()->set($sessionData);
        if (isset($decoded->exp)) {
            service('response')->setHeader('X-Token-Exp', (string) $decoded->exp);
        }
        return null;
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
    private function extractToken(RequestInterface $request): ?string
    {
        $authValue = trim($request->getHeaderLine('Authorization'));
        if ($authValue !== '' && preg_match('/^Bearer\s+(\S+)$/i', $authValue, $matches)) {
            return $matches[1];
        }
        $cookieToken = $request->getCookie('apk_access_token');
        return !empty($cookieToken) ? $cookieToken : null;
    }
    private function handleNoToken(RequestInterface $request)
    {
        return $this->clearAuthentication($request, 'Token tidak ditemukan. Silakan login terlebih dahulu.');
    }
    private function handleInvalidToken(RequestInterface $request, string $message)
    {
        return $this->clearAuthentication($request, $message);
    }
    private function clearAuthentication(RequestInterface $request, string $message)
    {
        session()->destroy();
        $response = service('response');
        $response->deleteCookie('apk_access_token', '', '/');
        if ($this->isAjaxJson($request)) {
            return $response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => $message,
                'redirect' => base_url('login')
            ]);
        }
        return redirect()->to(base_url('login'))->with('error', $message);
    }
    private function isAjaxJson(RequestInterface $request): bool
    {
        $accept = $request->getHeaderLine('Accept');
        $contentType = $request->getHeaderLine('Content-Type');
        $xRequested = $request->getHeaderLine('X-Requested-With');
        return stripos($accept, 'application/json') !== false
            || stripos($contentType, 'application/json') !== false
            || strtolower($xRequested) === 'xmlhttprequest'
            || (method_exists($request, 'isAJAX') && $request->isAJAX());
    }
}