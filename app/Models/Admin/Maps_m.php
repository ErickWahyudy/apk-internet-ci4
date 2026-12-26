<?php
namespace App\Models\Admin;
use CodeIgniter\Model;
class Maps_m extends Model
{
    protected $table = 'tb_maps';
    protected $primaryKey = 'id_maps';
    protected $returnType = 'array';
    private function joinTagihanTerakhir()
    {
        $subquery = "(SELECT t1.* FROM tb_tagihan t1 WHERE t1.id_tagihan = (
            SELECT t2.id_tagihan
            FROM tb_tagihan t2
            WHERE t2.id_pelanggan = t1.id_pelanggan
            ORDER BY t2.tahun DESC,
            CASE LOWER(t2.bulan)
                WHEN 'jan' THEN 1 WHEN '01' THEN 1 WHEN '1' THEN 1
                WHEN 'feb' THEN 2 WHEN '02' THEN 2 WHEN '2' THEN 2
                WHEN 'mar' THEN 3 WHEN '03' THEN 3 WHEN '3' THEN 3
                WHEN 'apr' THEN 4 WHEN '04' THEN 4 WHEN '4' THEN 4
                WHEN 'mei' THEN 5 WHEN 'may' THEN 5 WHEN '05' THEN 5 WHEN '5' THEN 5
                WHEN 'jun' THEN 6 WHEN '06' THEN 6 WHEN '6' THEN 6
                WHEN 'jul' THEN 7 WHEN '07' THEN 7 WHEN '7' THEN 7
                WHEN 'agu' THEN 8 WHEN 'aug' THEN 8 WHEN '08' THEN 8 WHEN '8' THEN 8
                WHEN 'sep' THEN 9 WHEN '09' THEN 9 WHEN '9' THEN 9
                WHEN 'okt' THEN 10 WHEN 'oct' THEN 10 WHEN '10' THEN 10
                WHEN 'nov' THEN 11 WHEN '11' THEN 11
                WHEN 'des' THEN 12 WHEN 'dec' THEN 12 WHEN '12' THEN 12
                ELSE 0
            END DESC,
            t2.id_tagihan DESC
            LIMIT 1
        ))";
        return $subquery;
    }
    public function viewPelangganAktif()
    {
        return $this->db->table('tb_maps')
            ->select('tb_pelanggan.id_pelanggan, tb_pelanggan.nama, tb_pelanggan.alamat, tb_pelanggan.no_hp, tagihan_terakhir.status, tagihan_terakhir.bulan, tagihan_terakhir.tahun, tagihan_terakhir.id_tagihan, tb_pelanggan.terdaftar_mulai, tb_maps.latitude, tb_maps.longitude')
            ->join('tb_pelanggan', 'tb_pelanggan.id_maps = tb_maps.id_maps')
            ->join($this->joinTagihanTerakhir() . ' AS tagihan_terakhir', 'tagihan_terakhir.id_pelanggan = tb_pelanggan.id_pelanggan', 'left', false)
            ->where('tb_pelanggan.status_plg', 'Aktif')
            ->get()
            ->getResultArray();
    }
    public function viewTagihanBelumLunas()
    {
        return $this->db->table('tb_maps')
            ->select('tb_pelanggan.id_pelanggan, tb_pelanggan.nama, tb_pelanggan.alamat, tb_pelanggan.no_hp, tagihan_terakhir.status, tagihan_terakhir.bulan, tagihan_terakhir.tahun, tagihan_terakhir.id_tagihan, tb_pelanggan.terdaftar_mulai, tb_maps.latitude, tb_maps.longitude')
            ->join('tb_pelanggan', 'tb_pelanggan.id_maps = tb_maps.id_maps')
            ->join($this->joinTagihanTerakhir() . ' AS tagihan_terakhir', 'tagihan_terakhir.id_pelanggan = tb_pelanggan.id_pelanggan')
            ->where('tb_pelanggan.status_plg', 'Aktif')
            ->where('tagihan_terakhir.status', 'BL')
            ->get()
            ->getResultArray();
    }
}