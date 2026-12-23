<?php
namespace App\Models\Admin;
use CodeIgniter\Model;
use Throwable;
class Tagihan_lain_m extends Model
{
    protected $table = 'tb_tagihan_lain';
    protected $primaryKey = 'id_tagihan_lain';
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_tagihan_lain',
        'id_pelanggan',
        'tagihan',
        'status',
        'tgl_bayar',
        'keterangan'
    ];
    protected $useTimestamps = false;
    protected $db;
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->db = \Config\Database::connect('apk_internet');
    }
    public function daftarTagihanTahun(int $tahun): array
    {
        return $this->db->table('tb_tagihan_lain tl')
            ->select('tl.id_tagihan_lain, tl.id_pelanggan, tl.tagihan, tl.status, tl.tgl_bayar, tl.keterangan, p.nama, p.no_hp')
            ->join('tb_pelanggan p', 'p.id_pelanggan = tl.id_pelanggan', 'left')
            ->where('YEAR(tl.tgl_bayar)', $tahun)
            ->orderBy('tl.tgl_bayar', 'DESC')
            ->orderBy('tl.id_tagihan_lain', 'DESC')
            ->get()
            ->getResultArray();
    }
    public function daftarPelangganAktif(): array
    {
        return $this->db->table('tb_pelanggan')
            ->select('id_pelanggan, nama, no_hp')
            ->where('status_plg', 'Aktif')
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();
    }
    public function pelangganAktifAda(string $idPelanggan): bool
    {
        return $this->db->table('tb_pelanggan')
            ->where('id_pelanggan', $idPelanggan)
            ->where('status_plg', 'Aktif')
            ->countAllResults() > 0;
    }
    public function tagihanAda(string $id): bool
    {
        return $this->db->table('tb_tagihan_lain')
            ->where('id_tagihan_lain', $id)
            ->countAllResults() > 0;
    }
    public function buatIdTagihan(): string
    {
        $row = $this->db->table('tb_tagihan_lain')
            ->selectMax('id_tagihan_lain')
            ->get()
            ->getRowArray();
        $idTerakhir = (string) ($row['id_tagihan_lain'] ?? '');
        $nomor = (int) substr($idTerakhir, 1, 3);
        $karakter = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        do {
            $nomor++;
            if ($nomor > 999) {
                $nomor = 1;
            }
            $prefix = 'L' . str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);
            $random = '';
            for ($i = 0; $i < 6; $i++) {
                $random .= $karakter[random_int(0, strlen($karakter) - 1)];
            }
            $idBaru = $prefix . $random;
        } while ($this->tagihanAda($idBaru));
        return $idBaru;
    }
    public function simpanTagihan(array $data): bool
    {
        return $this->db->table('tb_tagihan_lain')->insert($data);
    }
    public function ubahTagihan(string $id, array $data): bool
    {
        return $this->db->table('tb_tagihan_lain')
            ->where('id_tagihan_lain', $id)
            ->update($data);
    }
    public function hapusTagihan(string $id): bool
    {
        return $this->db->table('tb_tagihan_lain')
            ->where('id_tagihan_lain', $id)
            ->delete();
    }
    public function daftarTagihanBelumLunas(): array
    {
        return $this->db->table('tb_tagihan_lain tl')
            ->select('tl.*, p.nama, p.no_hp, p.email, p.alamat')
            ->join('tb_pelanggan p', 'p.id_pelanggan = tl.id_pelanggan', 'left')
            ->where('tl.status', 'BL')
            ->orderBy('tl.id_tagihan_lain', 'ASC')
            ->get()
            ->getResultArray();
    }
    public function daftarTagihanPelanggan(string $idPelanggan): array
    {
        return $this->db->table('tb_tagihan_lain')
            ->where('id_pelanggan', $idPelanggan)
            ->orderBy('id_tagihan_lain', 'DESC')
            ->get()
            ->getResultArray();
    }
    public function hitungTagihanBelumLunasPelanggan(string $idPelanggan): int
    {
        return $this->db->table('tb_tagihan_lain')
            ->where('id_pelanggan', $idPelanggan)
            ->where('status', 'BL')
            ->countAllResults();
    }
}