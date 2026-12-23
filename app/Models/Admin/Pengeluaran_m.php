<?php
namespace App\Models\Admin;

use CodeIgniter\Model;

class Pengeluaran_m extends Model
{
    protected $table = 'tb_pengeluaran';
    protected $primaryKey = 'id_pengeluaran';
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_pengeluaran',
        'jenis_pengeluaran',
        'biaya_pengeluaran',
        'tanggal',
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

    public function daftarPengeluaranTahun(int $tahun): array
    {
        return $this->db->table('tb_pengeluaran')
            ->select('id_pengeluaran, jenis_pengeluaran, biaya_pengeluaran, tanggal, keterangan')
            ->where('YEAR(tanggal)', $tahun)
            ->orderBy('tanggal', 'DESC')
            ->orderBy('id_pengeluaran', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function totalPengeluaranLunas(int $tahun): float
    {
        $row = $this->db->table('tb_pengeluaran')
            ->selectSum('biaya_pengeluaran', 'total')
            ->where('keterangan', 'LUNAS')
            ->where('YEAR(tanggal)', $tahun)
            ->get()
            ->getRowArray();

        return (float) ($row['total'] ?? 0);
    }

    public function pengeluaranAda(string $id): bool
    {
        return $this->db->table('tb_pengeluaran')
            ->where('id_pengeluaran', $id)
            ->countAllResults() > 0;
    }

    public function detailPengeluaran(string $id): ?array
    {
        return $this->db->table('tb_pengeluaran')
            ->where('id_pengeluaran', $id)
            ->get()
            ->getRowArray();
    }

    public function buatIdPengeluaran(): string
    {
        $row = $this->db->table('tb_pengeluaran')
            ->selectMax('id_pengeluaran')
            ->get()
            ->getRowArray();

        $idTerakhir = (string) ($row['id_pengeluaran'] ?? '');
        $nomor = (int) substr($idTerakhir, 1, 3);
        $karakter = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890';

        do {
            $nomor++;

            if ($nomor > 999) {
                $nomor = 1;
            }

            $prefix = 'S' . str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);
            $random = '';

            for ($i = 0; $i < 6; $i++) {
                $random .= $karakter[random_int(0, strlen($karakter) - 1)];
            }

            $idBaru = $prefix . $random;
        } while ($this->pengeluaranAda($idBaru));

        return $idBaru;
    }

    public function simpanPengeluaran(array $data): bool
    {
        return $this->db->table('tb_pengeluaran')->insert($data);
    }

    public function ubahPengeluaran(string $id, array $data): bool
    {
        return $this->db->table('tb_pengeluaran')
            ->where('id_pengeluaran', $id)
            ->update($data);
    }

    public function hapusPengeluaran(string $id): bool
    {
        return $this->db->table('tb_pengeluaran')
            ->where('id_pengeluaran', $id)
            ->delete();
    }
}
?>