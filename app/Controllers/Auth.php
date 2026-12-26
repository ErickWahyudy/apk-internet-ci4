<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\Login_m;
use App\Libraries\JWTHandler;
class Auth extends BaseController
{
    protected Login_m $loginModel;
    protected JWTHandler $jwtHandler;
    public function __construct()
    {
        $this->loginModel = new Login_m();
        $this->jwtHandler = new JWTHandler();
    }
    public function index()
    {
        $token = $this->request->getCookie('apk_access_token');
        if ($token) {
            $decoded = $this->jwtHandler->decodeToken($token);
            if ($decoded && ($decoded->type ?? '') === 'access') {
                $data = $decoded->data ?? new \stdClass();
                if (($data->level ?? '') === 'Administrator') {
                    return redirect()->to(base_url('admin-home'));
                }
                if (($data->level ?? '') === 'Teknisi') {
                    return redirect()->to(base_url('teknisi-home'));
                }
                if (($data->level ?? '') === 'Pelanggan') {
                    return redirect()->to(base_url('pelanggan-home'));
                }
            }
        }
        return view('auth/login', ['judul' => 'Login Aplikasi']);
    }
    public function login()
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405)->setJSON([
                'status' => 'error',
                'message' => 'Method tidak diizinkan.'
            ]);
        }
        $identity = trim((string) $this->request->getPost('username'));
        $passwordInput = (string) $this->request->getPost('password');
        if ($identity === '' || $passwordInput === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => 'Username dan password wajib diisi.'
            ]);
        }
        $password = md5($passwordInput);
        $user = $this->loginModel->admin($identity, $password);
        $role = 'Administrator';
        $redirect = 'admin-home';
        $accountType = 'admin';
        if (!$user) {
            $user = $this->loginModel->pelanggan($identity, $password);
            $role = 'Pelanggan';
            $redirect = 'pelanggan-home';
            $accountType = 'pelanggan';
        }
        if (!$user) {
            $user = $this->loginModel->teknisi($identity, $password);
            $role = 'Teknisi';
            $redirect = 'teknisi-home';
            $accountType = 'teknisi';
        }
        if (!$user) {
            $exists = $this->loginModel->identityExists($identity);
            return $this->response->setStatusCode(401)->setJSON([
                'status' => 'error',
                'message' => $exists ? 'Password Salah' : 'User tidak ditemukan'
            ]);
        }
        $userData = [
            'account_type' => $accountType,
            'level' => $role
        ];
        if ($accountType === 'pelanggan') {
            $userData['id_pelanggan'] = $user['id_pelanggan'] ?? null;
            $userData['nama'] = $user['nama'] ?? null;
            $userData['email'] = $user['email'] ?? null;
            $userData['no_hp'] = $user['no_hp'] ?? null;
        } else {
            $userData['id_pengguna'] = $user['id_pengguna'] ?? null;
            $userData['username'] = $user['username'] ?? null;
            $userData['nama'] = $user['nama'] ?? null;
        }
        try {
            $jwt = $this->jwtHandler->generateAccessToken($userData);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal membuat JWT login: {message}', ['message' => $e->getMessage()]);
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Konfigurasi autentikasi server belum benar.'
            ]);
        }
        $response = $this->response->setJSON([
            'status' => 'success',
            'message' => 'Login berhasil.',
            'redirect' => base_url($redirect),
            'user' => [
                'nama' => $user['nama'] ?? '',
                'level' => $role
            ]
        ]);
        $response->setCookie(
            'apk_access_token',
            $jwt,
            14400,
            '',
            '/',
            '',
            false,
            true,
            'Lax'
        );
        return $response;
    }
    public function logout()
    {
        $response = redirect()->to(base_url('login'));
        $response->deleteCookie('apk_access_token', '', '/');
        return $response;
    }
}