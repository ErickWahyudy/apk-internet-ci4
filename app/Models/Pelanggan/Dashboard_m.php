<?php
namespace App\Models\Pelanggan;
use CodeIgniter\Model;
use Config\Database;
class Dashboard_m extends Model
{
    protected $DBGroup = 'apk_internet';
    protected $dbInternet;
    public function __construct()
    {
        parent::__construct();
        $this->dbInternet = Database::connect('apk_internet');
    }
    public function getDashboard($idPelanggan): array
    {
        $db = $this->dbInternet;
        $countTagihanBL = $db->table('tb_tagihan')
            ->where('id_pelanggan', $idPelanggan)
            ->where('status', 'BL')
            ->countAllResults();
        $countTagihanBLLain = $db->table('tb_tagihan_lain')
            ->where('id_pelanggan', $idPelanggan)
            ->where('status', 'BL')
            ->countAllResults();
        $tagihan = $db->table('tb_tagihan')
            ->select('tb_tagihan.id_tagihan')
            ->select('tb_tagihan.uuid')
            ->select('tb_tagihan.id_pelanggan')
            ->select('tb_pelanggan.id_paket')
            ->select('tb_tagihan.bulan')
            ->select('tb_tagihan.tahun')
            ->select('tb_tagihan.status')
            ->select('tb_tagihan.tgl_bayar')
            ->select('tb_tagihan.tagihan')
            ->select('tb_pelanggan.nama')
            ->select('tb_paket.paket')
            ->join('tb_pelanggan', 'tb_pelanggan.id_pelanggan = tb_tagihan.id_pelanggan')
            ->join('tb_paket', 'tb_pelanggan.id_paket = tb_paket.id_paket')
            ->where('tb_tagihan.id_pelanggan', $idPelanggan)
            ->orderBy('tb_tagihan.id_tagihan', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();
        $informasi = $db->table('tb_informasi')
            ->orderBy('id_informasi', 'DESC')
            ->get()
            ->getResultArray();
        return [
            'count_tagihanBL' => $countTagihanBL,
            'count_tagihanBL_lain' => $countTagihanBLLain,
            'tagihan' => $tagihan,
            'informasi' => $informasi
        ];
    }
}