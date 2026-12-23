<?php
namespace App\Models\Admin;
use CodeIgniter\Model;
class TagihanLunas_m extends Model
{
    protected $DBGroup = 'apk_internet';
    protected $table = 'tb_tagihan';
    protected $primaryKey = 'id_tagihan';
    protected $returnType = 'array';
    protected $allowedFields = ['id_pelanggan','bulan','tahun','tagihan','uuid','status','tgl_bayar'];
    public function getTagihanLunas($dari, $sampai)
    {
        return $this->db->table('tb_tagihan t')
            ->select('t.*,p.nama,p.no_hp,b.bulan AS nama_bulan')
            ->join('tb_pelanggan p','p.id_pelanggan=t.id_pelanggan')
            ->join('tb_bulan b','b.id_bulan=t.bulan','left')
            ->where('t.tahun >=',$dari)
            ->where('t.tahun <=',$sampai)
            ->where('t.status','LS')
            ->orderBy('t.tgl_bayar','DESC')
            ->orderBy('t.id_tagihan','DESC')
            ->get()->getResultArray();
    }
    public function getTotalPembayaranBulanIni($tahun)
    {
        $bulan = date('m');
        $result = $this->db->table('tb_tagihan')
            ->selectSum('tagihan','total')
            ->where('status','LS')
            ->where('tahun',$tahun)
            ->where('bulan',(int)$bulan)
            ->get()->getRowArray();
        return (float)($result['total'] ?? 0);
    }
    public function getTagihanById($id)
    {
        return $this->db->table('tb_tagihan t')
            ->select('t.*,p.nama,p.no_hp,b.bulan AS nama_bulan')
            ->join('tb_pelanggan p','p.id_pelanggan=t.id_pelanggan')
            ->join('tb_bulan b','b.id_bulan=t.bulan','left')
            ->where('t.id_tagihan',$id)
            ->get()->getRowArray();
    }
    public function updateTagihan($id, $data)
    {
        return $this->db->table('tb_tagihan')
            ->where('id_tagihan',$id)
            ->update($data);
    }
    public function hapusTagihan($id)
    {
        return $this->db->table('tb_tagihan')
            ->where('id_tagihan',$id)
            ->delete();
    }
}