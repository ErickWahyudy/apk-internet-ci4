<?php
namespace App\Models\Admin;

use CodeIgniter\Model;
use Config\Database;

class Paket_m extends Model
{
    protected $DBGroup = 'apk_internet';
    protected $table = 'tb_paket';
    protected $primaryKey = 'id_paket';
    protected $returnType = 'array';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['id_paket', 'paket', 'tarif', 'ppn', 'qris'];
    protected $skipValidation = true;
    protected $dbInternet;

    public function __construct()
    {
        parent::__construct();
        $this->dbInternet = Database::connect('apk_internet');
    }

    public function daftarPaket(): array
    {
        return $this->dbInternet->table('tb_paket')
            ->select('id_paket,paket,tarif,ppn,qris')
            ->orderBy('id_paket', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function detailPaket(string $id): ?array
    {
        $row = $this->dbInternet->table('tb_paket')
            ->where('id_paket', $id)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function buatIdPaket(): string
    {
        $rows = $this->dbInternet->table('tb_paket')
            ->select('id_paket')
            ->like('id_paket', 'P', 'after')
            ->orderBy('id_paket', 'DESC')
            ->limit(1)
            ->get()
            ->getResultArray();

        $max = 0;

        foreach ($rows as $row) {
            if (preg_match('/^P(\d+)$/', $row['id_paket'], $m)) {
                $max = max($max, (int) $m[1]);
            }
        }

        for ($i = $max + 1; $i <= 999999; $i++) {
            $id = 'P' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);

            if (!$this->detailPaket($id)) {
                return $id;
            }
        }

        throw new \RuntimeException('Nomor ID paket sudah mencapai batas.');
    }

    public function simpanPaket(array $data): bool
    {
        return (bool) $this->dbInternet->table('tb_paket')->insert($data);
    }

    public function ubahPaket(string $id, array $data): bool
    {
        return (bool) $this->dbInternet->table('tb_paket')
            ->where('id_paket', $id)
            ->update($data);
    }

    public function hapusPaket(string $id): bool
    {
        return (bool) $this->dbInternet->table('tb_paket')
            ->where('id_paket', $id)
            ->delete();
    }
}