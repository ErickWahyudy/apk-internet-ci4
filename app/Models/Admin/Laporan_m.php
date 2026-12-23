<?php
namespace App\Models\Admin;
use CodeIgniter\Model;
class Laporan_m extends Model
{
    protected $db;
    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }
    public function getLaporanKeuangan($tahunMulai, $tahunSelesai)
    {
        $data = [];
        for ($tahun = $tahunSelesai; $tahun >= $tahunMulai; $tahun--) {
            $pemasukan = $this->db->table('tb_tagihan')
                ->selectSum('tagihan', 'total')
                ->where('status', 'LS')
                ->where('tahun', $tahun)
                ->get()
                ->getRow();
            $pengeluaran = $this->db->table('tb_pengeluaran')
                ->selectSum('biaya_pengeluaran', 'total')
                ->where('keterangan', 'LUNAS')
                ->where('YEAR(tanggal)', $tahun, false)
                ->get()
                ->getRow();
            $totalPemasukan = (float) ($pemasukan->total ?? 0);
            $totalPengeluaran = (float) ($pengeluaran->total ?? 0);
            $data[$tahun] = [
                'sum_tagihanLS' => $totalPemasukan,
                'pengeluaran' => $totalPengeluaran,
                'pendapatan_bersih' => $totalPemasukan - $totalPengeluaran
            ];
        }
        return $data;
    }
}