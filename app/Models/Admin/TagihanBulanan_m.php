<?php

namespace App\Models\Admin;

use CodeIgniter\Model;
use Config\Database;

class TagihanBulanan_m extends Model
{
    protected $DBGroup = 'apk_internet';
    protected $table = 'tb_tagihan';
    protected $primaryKey = 'id_tagihan';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'id_pelanggan',
        'bulan',
        'tahun',
        'tagihan',
        'uuid',
        'status',
        'tgl_bayar'
    ];
    protected $skipValidation = true;
    protected $dbInternet;

    public function __construct()
    {
        parent::__construct();
        $this->dbInternet = Database::connect('apk_internet');
    }

    public function daftarTunggakan(): array
    {
        $rows = $this->dbInternet->table('tb_tagihan t')
            ->select('t.id_tagihan,t.id_pelanggan,t.bulan,t.tahun,t.tagihan,t.uuid,t.status,t.tgl_bayar,p.nama,p.no_hp,p.alamat,p.email,pk.paket,pk.tarif')
            ->join('tb_pelanggan p', 'p.id_pelanggan = t.id_pelanggan', 'left')
            ->join('tb_paket pk', 'pk.id_paket = p.id_paket', 'left')
            ->where('t.status', 'BL')
            ->orderBy('t.id_pelanggan', 'ASC')
            ->orderBy('t.tahun', 'ASC')
            ->orderBy('t.bulan', 'ASC')
            ->orderBy('t.id_tagihan', 'ASC')
            ->get()
            ->getResultArray();

        $hasil = [];

        foreach ($rows as $row) {
            $id = (string) $row['id_pelanggan'];
            $uuid = trim((string) ($row['uuid'] ?? ''));

            if (!isset($hasil[$id])) {
                $hasil[$id] = [
                    'id_pelanggan' => $row['id_pelanggan'],
                    'nama' => $row['nama'] ?? '-',
                    'no_hp' => $row['no_hp'] ?? '',
                    'alamat' => $row['alamat'] ?? '',
                    'email' => $row['email'] ?? '',
                    'paket' => $row['paket'] ?? '-',
                    'tarif' => (float) ($row['tarif'] ?? 0),
                    'jumlah_bulan' => 0,
                    'total_tagihan' => 0,
                    'bulan_belum' => [],
                    'detail_tagihan' => [],
                    'id_tagihan_terlama' => $row['id_tagihan'],
                    'uuid_terlama' => ''
                ];
            }

            $hasil[$id]['jumlah_bulan']++;
            $hasil[$id]['total_tagihan'] += (float) $row['tagihan'];

            if ($hasil[$id]['uuid_terlama'] === '' && $uuid !== '') {
                $hasil[$id]['uuid_terlama'] = $uuid;
            }

            $namaBulan = $this->namaBulan((int) $row['bulan']);

            $row['uuid'] = $uuid;

            $hasil[$id]['bulan_belum'][] = [
                'id_tagihan' => $row['id_tagihan'],
                'bulan' => (int) $row['bulan'],
                'tahun' => (int) $row['tahun'],
                'nama_bulan' => $namaBulan,
                'label' => $namaBulan . ' ' . $row['tahun'],
                'tagihan' => (float) $row['tagihan'],
                'uuid' => $uuid,
                'status' => $row['status']
            ];

            $hasil[$id]['detail_tagihan'][] = $row;
        }

        return array_values($hasil);
    }

    public function detailTagihan(int $id): ?array
    {
        $row = $this->dbInternet->table('tb_tagihan t')
            ->select('t.*,p.nama,p.no_hp,p.alamat,p.email,pk.paket,pk.tarif')
            ->join('tb_pelanggan p', 'p.id_pelanggan = t.id_pelanggan', 'left')
            ->join('tb_paket pk', 'pk.id_paket = p.id_paket', 'left')
            ->where('t.id_tagihan', $id)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function ubahTagihan(int $id, array $data): bool
    {
        return $this->dbInternet->table('tb_tagihan')
            ->where('id_tagihan', $id)
            ->update($data);
    }

    public function hapusTagihan(int $id): bool
    {
        return $this->dbInternet->table('tb_tagihan')
            ->where('id_tagihan', $id)
            ->delete();
    }

    public function bayarTagihan(int $id): bool
    {
        return $this->dbInternet->table('tb_tagihan')
            ->where('id_tagihan', $id)
            ->where('status', 'BL')
            ->update([
                'status' => 'LS',
                'tgl_bayar' => date('Y-m-d')
            ]);
    }

    public function namaBulan(int $bulan): string
    {
        $daftar = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        return $daftar[$bulan] ?? (string) $bulan;
    }

    public function getDatabase()
    {
        return $this->dbInternet;
    }
}
?>