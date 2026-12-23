<?php
namespace App\Models\Admin;
use CodeIgniter\Model;
class Dashboard_m extends Model
{
    protected $DBGroup = 'apk_internet';
    public function getRingkasan(): array
    {
        $db = $this->db;
        $tahun = date('Y');
        $countPelangganAktif = $db->table('tb_pelanggan')
            ->where('status_plg', 'Aktif')
            ->countAllResults();
        $countPaket = $db->table('tb_paket')
            ->countAllResults();
        $countTagihanBelumLunas = $db->table('tb_tagihan')
            ->where('status', 'BL')
            ->countAllResults();
        $countTagihanLunas = $db->table('tb_tagihan')
            ->where('status', 'LS')
            ->countAllResults();
        $sumTagihanLunas = $db->table('tb_tagihan')
            ->selectSum('tagihan')
            ->where('status', 'LS')
            ->where('tahun', $tahun)
            ->get()
            ->getRowArray();
        $sumPengeluaran = $db->table('tb_pengeluaran')
            ->selectSum('biaya_pengeluaran')
            ->where('keterangan', 'LUNAS')
            ->where('YEAR(tanggal)', $tahun)
            ->get()
            ->getRowArray();
        $pendapatan = (float) ($sumTagihanLunas['tagihan'] ?? 0);
        $pengeluaran = (float) ($sumPengeluaran['biaya_pengeluaran'] ?? 0);
        return [
            'tahun' => $tahun,
            'count_plg' => $countPelangganAktif,
            'count_paket' => $countPaket,
            'count_tagihanBL' => $countTagihanBelumLunas,
            'count_tagihanLS' => $countTagihanLunas,
            'sum_tagihanLS' => $pendapatan,
            'pengeluaran' => $pengeluaran,
            'total_pendapatan' => $pendapatan - $pengeluaran,
        ];
    }
}