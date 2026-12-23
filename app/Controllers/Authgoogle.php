<?php

namespace App\Controllers;

use App\Libraries\JWTHandler;
use App\Models\Login_m;
use App\Models\LoginLog_m;
use CodeIgniter\RESTful\ResourceController;
use Google\Service\Oauth2;
use Google\Client;

class Authgoogle extends ResourceController
{
    protected $login_m;
    protected $jwtHandler;
    protected $loginLog_m;

    public function __construct()
    {
        $this->login_m = new Login_m();
        $this->jwtHandler = new JWTHandler();
        $this->loginLog_m = new LoginLog_m();

        helper(['url', 'form']);

        date_default_timezone_set('Asia/Jakarta');
    }

    // =========================================================
    // GOOGLE CLIENT
    // =========================================================
    private function googleClient()
    {
        $client = new Client();

        $client->setClientId(
            '1062112657620-ji57ur5s143pkvg5jd4uflu7u1j32cd9.apps.googleusercontent.com'
        );

        $client->setClientSecret(
            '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'
        );

        $client->setRedirectUri(
            'https://localhost:8082/auth-google/callback'
        );

        $client->addScope('email');
        $client->addScope('profile');

        $client->setPrompt('select_account');

        return $client;
    }

    // =========================================================
    // helper redirect setelah login (sinkron seperti Auth biasa)
    // =========================================================
    private function resolvePostLoginRedirect(): string
    {
        $target = session()->get('sso_redirect_after_login');

        if (is_string($target) && trim($target) !== '') {
            session()->remove('sso_redirect_after_login');
            return base_url('sso?redirect=' . rawurlencode($target));
        }

        return base_url('/');
    }

    // =========================================================
    // LOG URL TUJUAN KE LAST_MENU
    // =========================================================
    private function recordTargetUrlToLastMenuFromSession($accountType, $userId = null, $nim = null): void
    {
        try {
            $target = session()->get('sso_redirect_after_login');
            if (!is_string($target) || trim($target) === '') {
                return;
            }

            $target = trim($target);
            $dateNow = date('Y-m-d H:i:s');
            $loginLog_m = new \App\Models\LoginLog_m();

            // MAHASISWA
            if ($accountType === 'mahasiswa') {
                $nim = trim((string) $nim);
                if ($nim === '')
                    return;

                $candidateExact1 = 'MHS|' . $nim;
                $candidatePrefix = 'MHS|' . $nim . '|';

                $lastLog = $loginLog_m
                    ->where('id_user', $candidateExact1)
                    ->where('logout_time', null)
                    ->orderBy('login_time', 'DESC')
                    ->first();

                if (!$lastLog) {
                    $lastLog = $loginLog_m
                        ->like('id_user', $candidatePrefix, 'after')
                        ->where('logout_time', null)
                        ->orderBy('login_time', 'DESC')
                        ->first();
                }

                if ($lastLog) {
                    $loginLog_m->update($lastLog['id_log'], [
                        'last_menu' => $target,
                        'last_menu_time' => $dateNow
                    ]);
                }
                return;
            }

            // USER/PEGAWAI
            $userId = (int) $userId;
            if ($userId <= 0)
                return;

            $lastLog = $loginLog_m
                ->where('id_user', $userId)
                ->where('logout_time', null)
                ->orderBy('login_time', 'DESC')
                ->first();

            if ($lastLog) {
                $loginLog_m->update($lastLog['id_log'], [
                    'last_menu' => $target,
                    'last_menu_time' => $dateNow
                ]);
            }
        } catch (\Throwable $e) {
            log_message('error', 'recordTargetUrlToLastMenuFromSession failed: ' . $e->getMessage());
        }
    }

    // =========================================================
    // REDIRECT KE GOOGLE
    // =========================================================
    public function login()
    {
        $client = $this->googleClient();

        return redirect()->to($client->createAuthUrl());
    }

    // =========================================================
    // CALLBACK DARI GOOGLE
    // =========================================================
    public function callback()
    {
        try {
            $client = $this->googleClient();
            $code = $this->request->getGet('code');

            if (!$code) {
                return redirect()
                    ->to('/login')
                    ->with('error', 'Google authorization code tidak ditemukan');
            }

            $token = $client->fetchAccessTokenWithAuthCode($code);

            if (isset($token['error'])) {
                log_message('error', 'Google Token Error: ' . json_encode($token));
                return redirect()->to('/login')->with('error', 'Login Google gagal');
            }

            $client->setAccessToken($token);

            $googleService = new Oauth2($client);
            $googleUser = $googleService->userinfo->get();
            $googleProfilePic = $googleUser->picture;
            $email = strtolower(trim($googleUser->email));
            $name = trim($googleUser->name);

            // PEGAWAI
            $user = $this->login_m->getUserByCredentials($email);

            if ($user) {
                if (!isset($user['status_id']) || (int) $user['status_id'] !== 10) {
                    return redirect()->to('/login')->with('error', 'Akun Nonaktif');
                }

                $roles = $this->login_m->getUserRoles($user['id']);
                if (empty($roles)) {
                    return redirect()->to('/login')->with('error', 'Tidak punya akses');
                }

                $newAuthSso = bin2hex(random_bytes(32));
                $this->login_m->updateAuthSso($user['id'], $newAuthSso);

                $userData = [
                    'account_type' => 'user',
                    'id' => $user['id'],
                    'email' => $user['email'],
                    'username' => $user['username'],
                    'roles' => $roles,
                    'auth_sso' => $newAuthSso,
                    'google_login' => true,
                    'google_name' => $name,
                    'google_picture' => $googleProfilePic
                ];

                $accessToken = $this->jwtHandler->generateAccessToken($userData);
                $this->recordLoginLog($user['id']);

                // LOG URL TUJUAN KE LAST_MENU
                $this->recordTargetUrlToLastMenuFromSession('user', $user['id'], null);

                setcookie('sso_access_token', $accessToken, [
                    'expires' => time() + 14400,
                    'path' => '/',
                    'domain' => '',
                    'secure' => true,
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);

                return redirect()->to($this->resolvePostLoginRedirect());
            }

            // MAHASISWA
            $mahasiswa = $this->login_m->getMahasiswaByEmail($email);

            if ($mahasiswa) {
                if (isset($mahasiswa['status_id']) && (int) $mahasiswa['status_id'] !== 10) {
                    return redirect()->to('/login')->with('error', 'Akun Mahasiswa Nonaktif');
                }

                $newAuthSso = bin2hex(random_bytes(32));
                $this->login_m->updateAuthSsoMhs($mahasiswa['nim'], $newAuthSso);

                $userData = [
                    'account_type' => 'mahasiswa',
                    'nim' => $mahasiswa['nim'],
                    'email' => $mahasiswa['email'] ?? null,
                    'username' => $mahasiswa['nim'],
                    'roles' => ['mahasiswa'],
                    'auth_sso' => $newAuthSso,
                    'google_login' => true,
                    'google_name' => $name,
                    'google_picture' => $googleProfilePic
                ];

                $accessToken = $this->jwtHandler->generateAccessToken($userData);
                $this->recordLoginLogMahasiswaFallback($mahasiswa);

                // LOG URL TUJUAN KE LAST_MENU
                $this->recordTargetUrlToLastMenuFromSession('mahasiswa', null, $mahasiswa['nim'] ?? null);

                setcookie('sso_access_token', $accessToken, [
                    'expires' => time() + 14400,
                    'path' => '/',
                    'domain' => '',
                    'secure' => true,
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);

                return redirect()->to($this->resolvePostLoginRedirect());
            }

            $msg = 'Login Google gagal: Email <b>' . esc($email) . '</b> belum terdaftar di sistem SSO. '
                . 'Silakan login manual terlebih dahulu atau hubungi admin untuk mendaftarkan.';
            return redirect()->to('/login')->with('error', $msg);
        } catch (\Throwable $e) {
            log_message('error', 'Google Login Error: ' . $e->getMessage());
            return redirect()->to('/login')->with('error', 'Terjadi kesalahan login Google');
        }
    }

    private function recordLoginLog($id_user)
    {
        date_default_timezone_set('Asia/Jakarta');
        $agent = $this->request->getUserAgent();
        $browser = $agent->getBrowser() ?: 'Unknown';
        $version = $agent->getVersion() ?: '';
        $platform = $agent->getPlatform() ?: 'Unknown';

        $userAgentReadable = trim(sprintf(
            'google_login | %s %s on %s',
            $browser,
            $version,
            $platform
        ));

        $ip = $this->getRealIpAddress();

        try {
            $this->loginLog_m->save([
                'id_user' => $id_user,
                'login_time' => date('Y-m-d H:i:s'),
                'ip_address' => $ip,
                'user_agent' => $userAgentReadable,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'recordLoginLog failed: ' . $e->getMessage());
        }
    }

    private function recordLoginLogMahasiswaFallback($mahasiswa)
    {
        date_default_timezone_set('Asia/Jakarta');
        $agent = $this->request->getUserAgent();
        $browser = $agent->getBrowser() ?: 'Unknown';
        $version = $agent->getVersion() ?: '';
        $platform = $agent->getPlatform() ?: 'Unknown';

        $userAgentReadable = trim(sprintf(
            'google_login | %s %s on %s',
            $browser,
            $version,
            $platform
        ));

        $ip = $this->getRealIpAddress();

        $nim = trim((string) ($mahasiswa['nim'] ?? ''));
        $nama = trim((string) ($mahasiswa['nama_mhs'] ?? ''));

        $idUserLog = 'MHS|' . $nim . '|' . $nama;

        try {
            $this->loginLog_m->save([
                'id_user' => $idUserLog,
                'login_time' => date('Y-m-d H:i:s'),
                'ip_address' => $ip,
                'user_agent' => $userAgentReadable,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'recordLoginLogMahasiswaFallback failed: ' . $e->getMessage());
        }
    }

    private function getRealIpAddress()
    {
        $ip = $this->request->getIPAddress();
        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim($ips[0]);
        } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }
        return $ip;
    }
}
