<?php
namespace App\Models\Admin;
use CodeIgniter\Model;
class KonfirmasiBayar_m extends Model
{
    protected $table = 'tb_tagihan_konfirmasi';
    protected $primaryKey = 'id_konfirmasi';
    protected $returnType = 'array';
    public function view_konfirmasi_byr(): array
    {
        return $this->db->table('tb_tagihan_konfirmasi')
            ->select('tb_tagihan_konfirmasi.id_konfirmasi, tb_tagihan_konfirmasi.id_pelanggan, tb_tagihan_konfirmasi.id_tagihan, tb_tagihan_konfirmasi.uuid, tb_tagihan_konfirmasi.bukti_bayar, tb_tagihan_konfirmasi.tgl_konfirmasi, tb_pelanggan.nama, tb_tagihan.bulan, tb_tagihan.tahun, tb_tagihan.tagihan, tb_tagihan.status')
            ->join('tb_pelanggan', 'tb_tagihan_konfirmasi.id_pelanggan = tb_pelanggan.id_pelanggan')
            ->join('tb_tagihan', 'tb_tagihan_konfirmasi.id_tagihan = tb_tagihan.id_tagihan')
            ->orderBy('tb_tagihan_konfirmasi.tgl_konfirmasi', 'DESC')
            ->get()
            ->getResultArray();
    }
    public function konfirmasibyr_id(string $id): ?array
    {
        return $this->db->table('tb_tagihan_konfirmasi')
            ->where('id_konfirmasi', $id)
            ->get()
            ->getRowArray();
    }
    public function delete_konfir_bayar(string $id): bool
    {
        return $this->db->table('tb_tagihan_konfirmasi')
            ->where('id_konfirmasi', $id)
            ->delete();
    }
}