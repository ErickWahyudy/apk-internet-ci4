<?php
namespace App\Models\Admin;

use CodeIgniter\Model;
use Config\Database;

class Tagihan_m extends Model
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

    public function daftarBulan(): array
    {
        return $this->dbInternet->table('tb_bulan')
            ->select('id_bulan,bulan')
            ->orderBy('id_bulan', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function daftarPelangganAktif(): array
    {
        return $this->dbInternet->table('tb_pelanggan')
            ->select('tb_pelanggan.id_pelanggan,tb_pelanggan.nama,tb_pelanggan.email,tb_pelanggan.status_plg,tb_paket.paket,tb_paket.tarif')
            ->join('tb_paket', 'tb_pelanggan.id_paket = tb_paket.id_paket')
            ->where('tb_pelanggan.status_plg', 'Aktif')
            ->orderBy('tb_pelanggan.id_pelanggan', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function cekTagihanPelanggan(string $idPelanggan, int $bulan, int $tahun): bool
    {
        return $this->dbInternet->table('tb_tagihan')
            ->where('id_pelanggan', $idPelanggan)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->countAllResults() > 0;
    }

    public function buatUuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);

        return vsprintf(
            '%s%s-%s-%s-%s-%s%s%s',
            str_split(bin2hex($data), 4)
        );
    }

    public function buatTagihan(array $data): bool
    {
        return (bool) $this->dbInternet->table('tb_tagihan')->insert($data);
    }

    public function getDatabase()
    {
        return $this->dbInternet;
    }
    
}