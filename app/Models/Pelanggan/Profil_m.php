<?php
namespace App\Models\Pelanggan;

use CodeIgniter\Model;

class Profil_m extends Model
{
    protected $DBGroup = 'apk_internet';
    protected $table = 'tb_pelanggan';
    protected $primaryKey = 'id_pelanggan';
    protected $returnType = 'array';

    public function detailProfil(string $idPelanggan): ?array
    {
        $builder = $this->db->table('tb_pelanggan p');
        $builder->select('p.*, pk.paket, pk.tarif, m.latitude, m.longitude');
        $builder->join('tb_paket pk', 'pk.id_paket = p.id_paket', 'left');
        $builder->join('tb_maps m', 'm.id_maps = p.id_maps', 'left');
        $builder->where('p.id_pelanggan', $idPelanggan);
        $result = $builder->get()->getRowArray();

        return $result ?: null;
    }

    public function cekDuplikat(string $field, string $value, string $idPelanggan): bool
    {
        if (!in_array($field, ['email', 'no_hp'], true)) {
            return false;
        }

        return $this->db->table('tb_pelanggan')
            ->where($field, $value)
            ->where('id_pelanggan !=', $idPelanggan)
            ->countAllResults() > 0;
    }

    public function ubahProfil(string $idPelanggan, array $data): bool
    {
        return $this->db->table('tb_pelanggan')
            ->where('id_pelanggan', $idPelanggan)
            ->update([
                'nama' => $data['nama'],
                'alamat' => $data['alamat'],
                'no_hp' => $data['no_hp'],
                'email' => $data['email']
            ]);
    }

    public function ubahMapsProfil(string $idPelanggan, array $data): bool
    {
        $pelanggan = $this->db->table('tb_pelanggan')
            ->select('id_maps')
            ->where('id_pelanggan', $idPelanggan)
            ->get()
            ->getRowArray();

        if (!$pelanggan || empty($pelanggan['id_maps'])) {
            return false;
        }

        return $this->db->table('tb_maps')
            ->where('id_maps', $pelanggan['id_maps'])
            ->update([
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude']
            ]);
    }
}