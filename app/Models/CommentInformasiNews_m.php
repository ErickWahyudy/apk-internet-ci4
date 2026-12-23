<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentInformasiNews_m extends Model
{
    protected $DBGroup = 'sso_modul';
    protected $table = 'comment_informasi_news';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $allowedFields = [
        'id_user',
        'nama',
        'comment',
        'id_informasi_news',
        'root_id',
    ];

    public function getByNewsId(int $idInformasiNews): array
    {
        return $this
            ->where('id_informasi_news', $idInformasiNews)
            ->orderBy('created_at', 'ASC')
            ->findAll();
    }

    public function getById(int $id): ?array
    {
        return $this->find($id);
    }

    public function addComment(string $idUser, string $nama, string $comment, int $idInformasiNews, ?int $rootId = null): array
    {
        $data = [
            'id_user' => $idUser,
            'nama' => trim($nama),
            'comment' => trim($comment),
            'id_informasi_news' => $idInformasiNews,
            'root_id' => $rootId,
        ];

        if ($data['comment'] === '') {
            return ['success' => false, 'message' => 'Komentar tidak boleh kosong.', 'id' => null];
        }

        if ($data['nama'] === '') {
            return ['success' => false, 'message' => 'Nama user tidak valid.', 'id' => null];
        }

        if ($rootId !== null) {
            $root = $this->find($rootId);
            if (!$root) {
                return ['success' => false, 'message' => 'Root comment tidak ditemukan.', 'id' => null];
            }
            if ((int) $root['id_informasi_news'] !== $idInformasiNews) {
                return ['success' => false, 'message' => 'Root comment tidak sesuai dengan berita.', 'id' => null];
            }
        }

        $ok = $this->insert($data);

        return [
            'success' => (bool) $ok,
            'message' => $ok ? 'Komentar berhasil ditambahkan.' : 'Gagal menambahkan komentar.',
            'id' => $ok ? (int) $this->getInsertID() : null,
        ];
    }

    public function updateComment(int $id, string $comment): array
    {
        $comment = trim($comment);
        if ($comment === '') {
            return ['success' => false, 'message' => 'Komentar tidak boleh kosong.'];
        }

        $exists = $this->find($id);
        if (!$exists) {
            return ['success' => false, 'message' => 'Komentar tidak ditemukan.'];
        }

        $ok = $this->update($id, ['comment' => $comment]);

        return [
            'success' => (bool) $ok,
            'message' => $ok ? 'Komentar berhasil diupdate.' : 'Gagal update komentar.',
        ];
    }

    public function deleteComment(int $id): array
    {
        $exists = $this->find($id);
        if (!$exists) {
            return ['success' => false, 'message' => 'Komentar tidak ditemukan.'];
        }

        $this->db->transStart();
        $this->where('root_id', $id)->delete();
        $this->delete($id);
        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return ['success' => false, 'message' => 'Gagal menghapus komentar.'];
        }

        return ['success' => true, 'message' => 'Komentar berhasil dihapus.'];
    }

    public function getTreeByNewsId(int $idInformasiNews): array
    {
        $rows = $this
            ->where('id_informasi_news', $idInformasiNews)
            ->orderBy('created_at', 'ASC')
            ->findAll();

        $parents = [];
        $replies = [];

        foreach ($rows as $row) {
            if (empty($row['root_id'])) {
                $row['replies'] = [];
                $parents[$row['id']] = $row;
            } else {
                $replies[] = $row;
            }
        }

        foreach ($replies as $reply) {
            $rootId = (int) $reply['root_id'];
            if (isset($parents[$rootId])) {
                $parents[$rootId]['replies'][] = $reply;
            }
        }

        return array_values($parents);
    }
}
