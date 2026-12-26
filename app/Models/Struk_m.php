<?php
namespace App\Models;
use CodeIgniter\Model;
class Struk_m extends Model
{
    protected $DBGroup = 'apk_internet';
    public function getStrukBulanan($id_tagihan)
    {
        return $this->db->table('tb_tagihan t')
            ->select('t.id_tagihan,t.id_pelanggan,p.id_paket,t.bulan,t.tahun,t.tagihan,t.uuid,t.tgl_bayar,t.status,p.nama,p.alamat,b.bulan AS nama_bulan,pk.ppn')
            ->join('tb_pelanggan p','p.id_pelanggan=t.id_pelanggan')
            ->join('tb_bulan b','b.id_bulan=t.bulan')
            ->join('tb_paket pk','pk.id_paket=p.id_paket')
            ->where('t.id_tagihan',$id_tagihan)
            ->get()
            ->getRowArray();
    }
    public function getStrukTagihanLain($id_tagihan_lain)
    {
        return $this->db->table('tb_tagihan_lain tl')
            ->select('tl.id_tagihan_lain,tl.id_pelanggan,tl.tagihan,tl.keterangan,tl.status,tl.tgl_bayar,p.nama,p.alamat')
            ->join('tb_pelanggan p','p.id_pelanggan=tl.id_pelanggan')
            ->where('tl.id_tagihan_lain',$id_tagihan_lain)
            ->get()
            ->getRowArray();
    }
}