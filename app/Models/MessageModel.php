<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $cache;

    public function __construct()
    {
        parent::__construct();
        $this->cache = \Config\Services::cache();
    }

    private function getConversationKey($userId1, $userId2)
    {
        $ids = [$userId1, $userId2];
        sort($ids);
        return "messages_between_{$ids[0]}_{$ids[1]}";
    }

    public function getMessagesBetween($userId1, $userId2)
    {
        $key = $this->getConversationKey($userId1, $userId2);
        return $this->cache->get($key) ?? [];
    }

    public function saveMessageBetween($senderId, $receiverId, $message)
    {
        $key = $this->getConversationKey($senderId, $receiverId);
        $messages = $this->cache->get($key) ?? [];
        // pastikan properti user_id dan read selalu ada
        $message['user_id'] = $senderId;
        $message['read'] = false;
        $messages[] = $message;
        // 112 jam
        return $this->cache->save($key, $messages, 403200);
    }

    /**
     * Tandai semua pesan dari $fromId ke $toId sebagai sudah dibaca
     */
    public function markMessagesAsRead($fromId, $toId)
    {
        $key = $this->getConversationKey($fromId, $toId);
        $messages = $this->cache->get($key) ?? [];
        $updated = false;
        foreach ($messages as &$msg) {
            if (
                isset($msg['read']) &&
                !$msg['read'] &&
                isset($msg['user_id']) &&
                $msg['user_id'] == $fromId // pesan dari $fromId ke $toId
            ) {
                $msg['read'] = true;
                $updated = true;
            }
        }
        if ($updated) {
            $this->cache->save($key, $messages, 403200);
        }
    }

    /**
     * Hitung jumlah pesan belum dibaca yang masuk ke $toId, dari semua user lain
     */
    public function countUnreadMessages($toId, $allUserIds)
    {
        $count = 0;
        foreach ($allUserIds as $userId) {
            if ($userId == $toId) continue;
            $key = $this->getConversationKey($userId, $toId);
            $messages = $this->cache->get($key) ?? [];
            foreach ($messages as $msg) {
                if (
                    isset($msg['read']) &&
                    !$msg['read'] &&
                    isset($msg['user_id']) &&
                    $msg['user_id'] == $userId
                ) {
                    $count++;
                }
            }
        }
        return $count;
    }

    /**
     * Hitung jumlah pesan belum dibaca dari setiap user (untuk badge di sidebar)
     */
    public function countUnreadMessagesPerUser($toId, $allUserIds)
    {
        $result = [];
        foreach ($allUserIds as $userId) {
            if ($userId == $toId) continue;
            $key = $this->getConversationKey($userId, $toId);
            $messages = $this->cache->get($key) ?? [];
            $count = 0;
            foreach ($messages as $msg) {
                if (
                    isset($msg['read']) &&
                    !$msg['read'] &&
                    isset($msg['user_id']) &&
                    $msg['user_id'] == $userId
                ) {
                    $count++;
                }
            }
            if ($count > 0) {
                $result[$userId] = $count;
            }
        }
        return $result;
    }
}