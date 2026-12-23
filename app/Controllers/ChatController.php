<?php

namespace App\Controllers;

use App\Models\MessageModel;
use App\Models\Pengguna_m;
use CodeIgniter\RESTful\ResourceController;

class ChatController extends ResourceController
{
    protected $format = 'json';
    protected $penggunaModel;
    protected $messageModel;

    public function __construct()
    {
        $this->penggunaModel = new Pengguna_m();
        $this->messageModel = new MessageModel();
    }

    // Mendapatkan daftar pengguna
    public function getUsers()
    {
        // Ambil semua pengguna kecuali pengguna yang sedang login
        $currentUserId = session()->get('id_user');
        $users = $this->penggunaModel->findAll();

        // Filter out the current user
        $users = array_filter($users, function ($user) use ($currentUserId) {
            return $user['id_user'] != $currentUserId;
        });

        // Pastikan data pengguna aman untuk dikirim
        foreach ($users as &$user) {
            unset($user['password']);  // Hapus field sensitif
            // Tambahkan URL avatar jika ada
            $user['avatar_url'] = '/assets/images/widget-img.png';
        }

        return $this->respond([
            'status' => 'success',
            'users' => array_values($users)  // Reindex array setelah filter
        ], 200);
    }

    // Mengambil pesan chat antara dua pengguna
    public function getMessages($type = 'user')
    {
        $session = session();
        $currentUserId = $session->get('id_user');

        // Mendapatkan parameter 'with' dari query string
        $with = $this->request->getGet('with');
        if (!$with) {
            return $this->fail('Parameter "with" diperlukan.', 400);
        }

        // Pastikan bahwa 'with' adalah ID pengguna yang valid
        $receiver = $this->penggunaModel->find($with);
        if (!$receiver) {
            return $this->fail('Pengguna tidak ditemukan.', 404);
        }

        // Mengambil pesan dari cache
        $messages = $this->messageModel->getMessagesBetween($currentUserId, $with);

        // TANDAI semua pesan dari $with ke $currentUserId sebagai sudah dibaca
        $this->messageModel->markMessagesAsRead($with, $currentUserId);

        return $this->respond([
            'status' => 'success',
            'messages' => $messages
        ], 200);
    }

    // Mengirim pesan baru dan menyimpannya ke cache percakapan
    public function sendMessage($type = 'user')
    {
        $session = session();
        $currentUserId = $session->get('id_user');
        $json = $this->request->getJSON(true);
        $message = isset($json['message']) ? trim($json['message']) : '';
        $with = isset($json['with']) ? $json['with'] : null;

        if (empty($message) || empty($with)) {
            return $this->fail('Pesan dan parameter "with" tidak boleh kosong.', 400);
        }

        $receiver = $this->penggunaModel->find($with);
        if (!$receiver) {
            return $this->fail('Pengguna tidak ditemukan.', 404);
        }

        $senderName = session()->get('nama') ?? 'Anonymous';
        $messageData = [
            'user_id' => $currentUserId,  // tambahkan id pengirim
            'user' => $senderName,
            'message' => htmlspecialchars($message, ENT_QUOTES, 'UTF-8'),
            'timestamp' => date('Y-m-d H:i:s'),
            'read' => false  // default unread untuk penerima
        ];

        $success = $this->messageModel->saveMessageBetween($currentUserId, $with, $messageData);

        if ($success) {
            return $this->respondCreated([
                'status' => 'success',
                'message' => 'Pesan berhasil dikirim.'
            ]);
        } else {
            return $this->failServerError('Gagal menyimpan pesan.');
        }
    }

    // API untuk mendapatkan jumlah pesan belum dibaca (unread count)
    public function getUnreadCount()
    {
        $session = session();
        $currentUserId = $session->get('id_user');
        $users = $this->penggunaModel->findAll();
        $userIds = array_column($users, 'id_user');

        $count = $this->messageModel->countUnreadMessages($currentUserId, $userIds);

        return $this->respond(['count' => $count], 200);
    }

    public function getUnreadCountPerUser()
    {
        $session = session();
        $currentUserId = $session->get('id_user');
        $users = $this->penggunaModel->findAll();
        $userIds = array_column($users, 'id_user');
        $result = $this->messageModel->countUnreadMessagesPerUser($currentUserId, $userIds);
        return $this->respond(['status' => 'success', 'unread' => $result], 200);
    }
}
