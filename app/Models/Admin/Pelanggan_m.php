<?php

namespace App\Models\Admin;

use CodeIgniter\Model;
use Config\Database;
use Throwable;

class Pelanggan_m extends Model
{
    protected $DBGroup = 'apk_internet';
    protected $table = 'tb_pelanggan';
    protected $primaryKey = 'id_pelanggan';
    protected $returnType = 'array';
    protected $useAutoIncrement = false;
    protected $allowedFields = [
        'id_pelanggan', 'nama', 'alamat', 'no_hp', 'terdaftar_mulai', 'email',
        'password', 'level', 'id_paket', 'status_plg', 'id_maps', 'id_token', 'catatan'
    ];
    protected $skipValidation = true;

    protected $dbInternet;

    public function __construct()
    {
        parent::__construct();
        $this->dbInternet = Database::connect('apk_internet');
    }

    public function daftarPelanggan(): array
    {
        return $this->dbInternet->table('tb_pelanggan p')
            ->select('p.id_pelanggan,p.nama,p.alamat,p.no_hp,p.email,p.terdaftar_mulai,p.status_plg,p.id_paket,p.id_maps,p.level,p.id_token,p.catatan,pk.paket,pk.tarif,m.latitude,m.longitude')
            ->join('tb_paket pk', 'pk.id_paket = p.id_paket', 'left')
            ->join('tb_maps m', 'm.id_maps = p.id_maps', 'left')
            ->orderBy('p.id_pelanggan', 'ASC')
            ->get()->getResultArray();
    }

    public function detailPelanggan(string $id): ?array
    {
        $data = $this->dbInternet->table('tb_pelanggan p')
            ->select('p.*,pk.paket,pk.tarif,m.latitude,m.longitude')
            ->join('tb_paket pk', 'pk.id_paket = p.id_paket', 'left')
            ->join('tb_maps m', 'm.id_maps = p.id_maps', 'left')
            ->where('p.id_pelanggan', $id)
            ->get()->getRowArray();
        return $data ?: null;
    }

    public function daftarPaket(): array
    {
        return $this->dbInternet->table('tb_paket')->select('id_paket,paket,tarif')->orderBy('paket', 'ASC')->get()->getResultArray();
    }

    public function cekDuplikat(string $kolom, string $nilai, ?string $idPelanggan = null): bool
    {
        if (!in_array($kolom, ['no_hp', 'email'], true) || trim($nilai) === '') {
            return false;
        }
        $builder = $this->dbInternet->table('tb_pelanggan')->where($kolom, trim($nilai));
        if ($idPelanggan !== null && $idPelanggan !== '') {
            $builder->where('id_pelanggan !=', $idPelanggan);
        }
        return $builder->countAllResults() > 0;
    }

    public function buatIdPelanggan(): string
    {
        $rows = $this->dbInternet->table('tb_pelanggan')->select('id_pelanggan')->like('id_pelanggan', 'C', 'after')->get()->getResultArray();
        $max = 0;
        foreach ($rows as $row) {
            if (preg_match('/^C(\d+)/', (string) ($row['id_pelanggan'] ?? ''), $match)) {
                $max = max($max, (int) $match[1]);
            }
        }
        return 'C' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT) . substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
    }

    public function buatIdMaps(): string
    {
        do {
            $id = substr(bin2hex(random_bytes(12)), 0, 15);
            $exists = $this->dbInternet->table('tb_maps')->where('id_maps', $id)->countAllResults() > 0;
        } while ($exists);
        return $id;
    }

    public function simpanPelanggan(array $data, array $koordinat): bool
    {
        $this->dbInternet->transBegin();
        try {
            $idMaps = $this->buatIdMaps();
            $data['id_pelanggan'] = $this->buatIdPelanggan();
            $data['id_maps'] = $idMaps;
            $data['level'] = $data['level'] ?? 'PLG';
            $data['id_token'] = $data['id_token'] ?? '';
            $data['catatan'] = $data['catatan'] ?? '';

            $mapInserted = $this->dbInternet->table('tb_maps')->insert([
                'id_maps' => $idMaps,
                'latitude' => (string) ($koordinat['latitude'] ?? ''),
                'longitude' => (string) ($koordinat['longitude'] ?? '')
            ]);
            if (!$mapInserted) {
                throw new \RuntimeException('Gagal menyimpan lokasi pelanggan: ' . json_encode($this->dbInternet->error()));
            }
            if (!$this->dbInternet->table('tb_pelanggan')->insert($data)) {
                throw new \RuntimeException('Gagal menyimpan data pelanggan: ' . json_encode($this->dbInternet->error()));
            }
            if ($this->dbInternet->transStatus() === false) {
                throw new \RuntimeException('Transaksi penyimpanan pelanggan gagal: ' . json_encode($this->dbInternet->error()));
            }
            $this->dbInternet->transCommit();
            return true;
        } catch (Throwable $e) {
            $this->dbInternet->transRollback();
            log_message('error', '[Pelanggan_m::simpanPelanggan] ' . $e->getMessage());
            throw $e;
        }
    }

    public function ubahPelanggan(string $id, array $data, array $koordinat): bool
    {
        $this->dbInternet->transBegin();
        try {
            $lama = $this->dbInternet->table('tb_pelanggan')->where('id_pelanggan', $id)->get()->getRowArray();
            if (!$lama) {
                throw new \RuntimeException('Data pelanggan tidak ditemukan.');
            }
            $idMaps = $lama['id_maps'];
            $data['id_pelanggan'] = $id;
            $data['id_maps'] = $idMaps;
            // Kolom lama yang tidak ada di form wajib tetap dipertahankan.
            $data['level'] = $lama['level'] ?? 'PLG';
            $data['id_token'] = $lama['id_token'] ?? '';
            $data['catatan'] = $lama['catatan'] ?? '';

            $mapExists = $this->dbInternet->table('tb_maps')->where('id_maps', $idMaps)->countAllResults() > 0;
            if ($mapExists) {
                $mapUpdated = $this->dbInternet->table('tb_maps')->where('id_maps', $idMaps)->update([
                    'latitude' => (string) ($koordinat['latitude'] ?? ''),
                    'longitude' => (string) ($koordinat['longitude'] ?? '')
                ]);
                if (!$mapUpdated) {
                    throw new \RuntimeException('Gagal memperbarui koordinat: ' . json_encode($this->dbInternet->error()));
                }
            } else {
                if (!$this->dbInternet->table('tb_maps')->insert([
                    'id_maps' => $idMaps,
                    'latitude' => (string) ($koordinat['latitude'] ?? ''),
                    'longitude' => (string) ($koordinat['longitude'] ?? '')
                ])) {
                    throw new \RuntimeException('Gagal membuat data koordinat: ' . json_encode($this->dbInternet->error()));
                }
            }

            if (!$this->dbInternet->table('tb_pelanggan')->where('id_pelanggan', $id)->update($data)) {
                throw new \RuntimeException('Gagal memperbarui data pelanggan: ' . json_encode($this->dbInternet->error()));
            }
            if ($this->dbInternet->transStatus() === false) {
                throw new \RuntimeException('Transaksi update pelanggan gagal: ' . json_encode($this->dbInternet->error()));
            }
            $this->dbInternet->transCommit();
            return true;
        } catch (Throwable $e) {
            $this->dbInternet->transRollback();
            log_message('error', '[Pelanggan_m::ubahPelanggan] ID=' . $id . ' | ' . $e->getMessage());
            throw $e;
        }
    }

    public function ubahCatatanPelanggan(string $id, string $catatan): bool
    {
        return $this->dbInternet->table('tb_pelanggan')
            ->where('id_pelanggan', $id)
            ->update(['catatan' => $catatan]);
    }

    public function ubahStatusPelanggan(string $id, string $status): bool
    {
        return $this->dbInternet->table('tb_pelanggan')->where('id_pelanggan', $id)->update(['status_plg' => $status]);
    }

    public function ubahPasswordPelanggan(string $id, array $data): bool
    {
        return $this->dbInternet->table('tb_pelanggan')->where('id_pelanggan', $id)->update($data);
    }

    public function detailPelangganByEmail(string $email): ?array
    {
        $data = $this->dbInternet->table('tb_pelanggan p')
            ->select('p.*,pk.paket,pk.tarif,m.latitude,m.longitude')
            ->join('tb_paket pk', 'pk.id_paket = p.id_paket', 'left')
            ->join('tb_maps m', 'm.id_maps = p.id_maps', 'left')
            ->where('p.email', $email)
            ->get()->getRowArray();
        return $data ?: null;
    }

    public function hapusPelanggan(string $id): bool
    {
        $this->dbInternet->transBegin();
        try {
            $pelanggan = $this->dbInternet->table('tb_pelanggan')->select('id_maps')->where('id_pelanggan', $id)->get()->getRowArray();
            if (!$pelanggan) {
                throw new \RuntimeException('Data pelanggan tidak ditemukan.');
            }
            if (!$this->dbInternet->table('tb_pelanggan')->where('id_pelanggan', $id)->delete()) {
                throw new \RuntimeException('Gagal menghapus pelanggan.');
            }
            if (!empty($pelanggan['id_maps'])) {
                $this->dbInternet->table('tb_maps')->where('id_maps', $pelanggan['id_maps'])->delete();
            }
            $this->dbInternet->transCommit();
            return true;
        } catch (Throwable $e) {
            $this->dbInternet->transRollback();
            log_message('error', '[Pelanggan_m::hapusPelanggan] ID=' . $id . ' | ' . $e->getMessage());
            throw $e;
        }
    }
}