<?php

namespace App\Controllers;

use App\Libraries\JWTHandler;
use App\Models\Login_m;
use App\Models\LoginLog_m;
use App\Models\Pengguna_m;
use CodeIgniter\RESTful\ResourceController;

class Auth_superadmin extends ResourceController
{
    protected Login_m $login_m;
    protected Pengguna_m $pengguna_m;
    protected JWTHandler $jwtHandler;
    protected LoginLog_m $loginLog_m;

    private string $tokenCookieName = 'sso_access_token';

    public function __construct()
    {
        $this->login_m = new Login_m();
        $this->pengguna_m = new Pengguna_m();
        $this->jwtHandler = new JWTHandler();
        $this->loginLog_m = new LoginLog_m();

        helper(['url', 'form']);
        session();

        $roles = session()->get('roles');
        if (!in_array('/administrator', $roles) && !in_array('/admin_sso', $roles)) {
            header('Location: /access-denied');
            exit();
        }
    }

    public function loginAs()
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405)->setJSON([
                'status' => 'error',
                'message' => 'Invalid request method'
            ]);
        }

        try {
            $currentUserId = session()->get('id') ?? session()->get('user_id');
            $currentRoles = session()->get('roles') ?? [];

            if (is_string($currentRoles)) {
                $currentRoles = array_filter(array_map('trim', explode(',', $currentRoles)));
            } else {
                $currentRoles = (array) $currentRoles;
            }

            if (!$currentUserId) {
                return $this->response->setStatusCode(401)->setJSON([
                    'status' => 'error',
                    'message' => 'Anda harus login terlebih dahulu'
                ]);
            }

            if (!in_array('/administrator', $currentRoles) && !in_array('/admin_sso', $currentRoles)) {
                return $this->response->setStatusCode(403)->setJSON([
                    'status' => 'error',
                    'message' => 'Hanya superadmin yang dapat menggunakan fitur ini'
                ]);
            }

            $targetUserId = trim((string) $this->request->getPost('user_id'));
            if ($targetUserId === '') {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'message' => 'User ID tidak boleh kosong'
                ]);
            }

            $targetUser = $this->login_m->getUserById($targetUserId);
            if (!$targetUser) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'User tidak ditemukan'
                ]);
            }

            if ((int) ($targetUser['status_id'] ?? 0) !== 10) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'message' => 'User tidak aktif'
                ]);
            }

            $targetRolesString = $this->login_m->getUserRoles($targetUser['id']);
            $targetRoles = $this->normalizeRoles($targetRolesString);

            $newAuthSso = bin2hex(random_bytes(32));
            $ok = $this->login_m->updateAuthSso($targetUser['id'], $newAuthSso);  // kolom DB kamu auth_sso/auth_key sesuaikan di model
            if (!$ok) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Gagal memperbarui auth key'
                ]);
            }

            // PENTING: samakan dengan yang dibaca JwtMiddleware
            $jwtPayload = [
                'id' => $targetUser['id'],
                'email' => $targetUser['email'] ?? null,
                'username' => $targetUser['username'] ?? null,
                'roles' => $targetRoles,
                'account_type' => 'user',
                'auth_sso' => $newAuthSso,
                'logged_in_as_by' => (string) $currentUserId,
            ];

            $accessToken = $this->jwtHandler->generateAccessToken($jwtPayload);

            session()->set([
                'account_type' => 'user',
                'id' => $targetUser['id'],
                'user_id' => $targetUser['user_id'] ?? $targetUser['id'],
                'email' => $targetUser['email'] ?? null,
                'username' => $targetUser['username'] ?? null,
                'roles' => $targetRoles,
                'logged_in' => true,
                'logged_in_as_by' => (string) $currentUserId,
            ]);

            $this->recordLoginLog($targetUser['id'], true, $currentUserId, 'login_as');
            $this->setAccessTokenCookie($accessToken);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Berhasil login sebagai ' . ($targetUser['username'] ?? $targetUser['email']),
                'redirect' => base_url('/')
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Login As Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem'
            ]);
        }
    }

    protected function setAccessTokenCookie(string $token): void
    {
        $this->response->setCookie([
            'name' => $this->tokenCookieName,  // HARUS sso_access_token
            'value' => $token,
            'expire' => 3600,
            'path' => '/',
            'secure' => false,  // true jika https
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    protected function normalizeRoles($rawRoles): array
    {
        if (is_string($rawRoles)) {
            return array_values(array_filter(array_map('trim', explode(',', $rawRoles))));
        }
        return array_values(array_filter((array) $rawRoles));
    }

    private function recordLoginLog(
        $id_user,
        $viaFace = false,
        $loggedInBy = null,
        $loginType = 'normal'
    ) {
        date_default_timezone_set('Asia/Jakarta');

        $agent = $this->request->getUserAgent();

        $browser = $agent->getBrowser() ?: 'Unknown';
        $version = $agent->getVersion() ?: '';
        $platform = $agent->getPlatform() ?: 'Unknown';

        $userAgentReadable = trim(sprintf(
            '%s %s on %s',
            $browser,
            $version,
            $platform
        ));

        // Login menggunakan Face ID
        if ($viaFace && $loginType === 'face') {
            $userAgentReadable = 'face_id | ' . $userAgentReadable;
        }

        // Login As oleh Superadmin
        if ($loginType === 'login_as' && !empty($loggedInBy)) {
            // Ambil data superadmin
            $admin = $this->login_m->getUserById($loggedInBy);

            $adminName = $admin['username']
                ?? $admin['email']
                ?? $loggedInBy;

            $userAgentReadable = 'superadmin | ' . $adminName . ' | ' . $userAgentReadable;
        }

        $ip = $this->getRealIpAddress();

        try {
            $data = [
                'id_user' => $id_user,
                'login_time' => date('Y-m-d H:i:s'),
                'ip_address' => $ip,
                'user_agent' => $userAgentReadable,
            ];

            $this->loginLog_m->save($data);
        } catch (\Throwable $e) {
            log_message(
                'error',
                'recordLoginLog failed for user '
                    . $id_user
                    . ': '
                    . $e->getMessage()
            );
        }
    }

    private function recordLoginLogMahasiswaFallback(array $mhs, $viaFace = false, $faceSimilarity = null)
    {
        date_default_timezone_set('Asia/Jakarta');

        $agent = $this->request->getUserAgent();
        $browser = $agent->getBrowser() ?: 'Unknown';
        $version = $agent->getVersion() ?: '';
        $platform = $agent->getPlatform() ?: 'Unknown';

        $userAgentReadable = trim(sprintf('%s %s on %s', $browser, $version, $platform));
        if ($viaFace && $faceSimilarity !== null) {
            $userAgentReadable = sprintf('face_id | %s', $userAgentReadable);
        }

        $ip = $this->getRealIpAddress();
        $nim = trim((string) ($mhs['nim'] ?? ''));
        $nama = trim((string) ($mhs['nama_mhs'] ?? ''));

        $idUserLog = 'MHS|' . $nim . '|' . $nama;

        try {
            $loginLog_m = new \App\Models\LoginLog_m();
            $loginLog_m->save([
                'id_user' => $idUserLog,
                'login_time' => date('Y-m-d H:i:s'),
                'ip_address' => $ip,
                'user_agent' => $userAgentReadable,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'recordLoginLogMahasiswaFallback failed for ' . $idUserLog . ': ' . $e->getMessage());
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

    private function buildMahasiswaLogIdFromSession(): string
    {
        $nim = trim((string) session()->get('nama_status2'));  // nama_status2 sudah diset di JwtMiddleware untuk mahasiswa untuk menyimpan nim
        return 'MHS|' . $nim;
    }

    private function buildMahasiswaLogIdFromToken(object $data): string
    {
        $nim = trim((string) session()->get('nama_status2'));
        return 'MHS|' . $nim;
    }

    public function update_last_menu()
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setJSON(['status' => 'error'], 405);
        }

        $json = $this->request->getJSON(true);
        $menu = $json['menu'] ?? '';
        $menu = is_string($menu) ? trim($menu) : '';

        if ($menu === '') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Menu kosong'
            ], 400);
        }

        // Ambil token dari cookie (atau Authorization Bearer)
        $token = $this->request->getCookie('sso_access_token');
        if (!$token) {
            $authValue = $this->request->getHeaderLine('Authorization');
            if (!empty($authValue) && preg_match('/Bearer\s+(\S+)/i', $authValue, $m)) {
                $token = $m[1];
            }
        }

        if (!$token) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Token tidak ditemukan'
            ], 401);
        }

        $decoded = $this->jwtHandler->decodeToken($token);
        if (!$decoded || ($decoded->type ?? '') !== 'access' || !isset($decoded->data)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Token invalid'
            ], 401);
        }

        $data = $decoded->data;
        $accountType = $data->account_type ?? null;

        date_default_timezone_set('Asia/Jakarta');
        $dateNow = date('Y-m-d H:i:s');

        $loginLog_m = new \App\Models\LoginLog_m();

        // =========================================================
        // MAHASISWA
        // =========================================================
        if ($accountType === 'mahasiswa') {
            $nim = trim((string) ($data->nim ?? ''));

            if ($nim === '') {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Token mahasiswa tidak punya NIM'
                ], 401);
            }

            // Kandidat id_user mahasiswa (menyesuaikan data yang mungkin sudah tersimpan)
            $candidateExact1 = 'MHS|' . $nim;  // format stabil
            $candidatePrefix = 'MHS|' . $nim . '|';  // format lama (nama di belakang)

            // Cari log terakhir yang belum logout:
            // 1) coba exact MHS|nim
            $lastLog = $loginLog_m
                ->where('id_user', $candidateExact1)
                ->where('logout_time', null)
                ->orderBy('login_time', 'DESC')
                ->first();

            // 2) kalau tidak ketemu, coba format lama MHS|nim|<nama> pakai LIKE
            if (!$lastLog) {
                $lastLog = $loginLog_m
                    ->like('id_user', $candidatePrefix, 'after')  // id_user LIKE 'MHS|nim|%'
                    ->where('logout_time', null)
                    ->orderBy('login_time', 'DESC')
                    ->first();
            }

            if (!$lastLog) {
                // Biar gampang debug (boleh hapus setelah beres)
                log_message('error', 'update_last_menu mhs: log aktif tidak ditemukan untuk nim=' . $nim
                    . ' (coba id_user=' . $candidateExact1 . ' atau prefix=' . $candidatePrefix . ')');

                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Log login aktif mahasiswa tidak ditemukan'
                ], 404);
            }

            $loginLog_m->update($lastLog['id_log'], [
                'last_menu' => $menu,
                'last_menu_time' => $dateNow
            ]);

            return $this->response->setJSON(['status' => 'ok']);
        }

        // =========================================================
        // USER/PEGAWAI
        // =========================================================
        $userId = $data->id ?? null;
        if (!$userId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Token user tidak punya ID'
            ], 401);
        }

        $lastLog = $loginLog_m
            ->where('id_user', $userId)
            ->where('logout_time', null)
            ->orderBy('login_time', 'DESC')
            ->first();

        if (!$lastLog) {
            log_message('error', 'update_last_menu user: log aktif tidak ditemukan untuk id=' . $userId);

            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Log login aktif user tidak ditemukan'
            ], 404);
        }

        $loginLog_m->update($lastLog['id_log'], [
            'last_menu' => $menu,
            'last_menu_time' => $dateNow
        ]);

        return $this->response->setJSON(['status' => 'ok']);
    }

    private function recordLogoutLogMahasiswaFallback(): void
    {
        date_default_timezone_set('Asia/Jakarta');

        // ambil dari session yang diset JwtMiddleware
        $nim = trim((string) session()->get('nama_status2'));  // pastikan JwtMiddleware menyet ini
        $nama = trim((string) session()->get('first_name'));  // pastikan JwtMiddleware menyet ini

        $idUserLog = 'MHS|' . $nim . '|' . $nama;

        try {
            $loginLog_m = new LoginLog_m();
            $loginLog_m->updateLogoutTime($idUserLog, date('Y-m-d H:i:s'));
        } catch (\Throwable $e) {
            log_message('error', 'recordLogoutLogMahasiswaFallback failed for ' . $idUserLog . ': ' . $e->getMessage());
        }
    }

    private function recordLogoutLog($id_user)
    {
        // gmt +7
        date_default_timezone_set('Asia/Jakarta');

        $loginLog_m = new LoginLog_m();
        $loginLog_m->updateLogoutTime($id_user, date('Y-m-d H:i:s'));
    }
}
