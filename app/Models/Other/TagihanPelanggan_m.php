<?php
namespace App\Models\Other;

use CodeIgniter\Model;

class TagihanPelanggan_m extends Model
{
    protected $table = 'tb_tagihan';
    protected $primaryKey = 'id_tagihan';
    protected $returnType = 'array';

    public function view_uuid(string $uuid): ?array
    {
        return $this->db->table('tb_tagihan')
            ->select('tb_tagihan.*, tb_pelanggan.*, tb_paket.*')
            ->join('tb_pelanggan', 'tb_tagihan.id_pelanggan = tb_pelanggan.id_pelanggan')
            ->join('tb_paket', 'tb_pelanggan.id_paket = tb_paket.id_paket')
            ->where('tb_tagihan.uuid', $uuid)
            ->get()
            ->getRowArray();
    }

    public function view_tunggakan_uuid(string $uuid): ?array
    {
        $tagihan = $this->db->table('tb_tagihan')
            ->select('id_pelanggan')
            ->where('uuid', $uuid)
            ->get()
            ->getRowArray();

        if (!$tagihan) {
            return null;
        }

        $idPelanggan = $tagihan['id_pelanggan'];

        $pelanggan = $this->db->table('tb_pelanggan')
            ->where('id_pelanggan', $idPelanggan)
            ->get()
            ->getRowArray();

        if (!$pelanggan) {
            return null;
        }

        $detail = $this->db->table('tb_tagihan')
            ->select('id_tagihan, bulan, tahun, tagihan, uuid, status')
            ->where('id_pelanggan', $idPelanggan)
            ->where('status', 'BL')
            ->orderBy('tahun', 'ASC')
            ->orderBy('bulan', 'ASC')
            ->get()
            ->getResultArray();

        $total = 0;
        $bulanBelum = [];

        foreach ($detail as $row) {
            $nominal = (float) ($row['tagihan'] ?? 0);
            $total += $nominal;

            $bulanBelum[] = [
                'id_tagihan' => $row['id_tagihan'],
                'bulan' => $row['bulan'],
                'tahun' => $row['tahun'],
                'label' => $row['bulan'] . ' ' . $row['tahun'],
                'tagihan' => $nominal,
                'uuid' => $row['uuid'],
                'status' => $row['status']
            ];
        }

        $qrisPaket = $this->db->table('tb_paket')
            ->select('id_paket, paket, tarif, qris')
            ->where('tarif', $total)
            ->get()
            ->getRowArray();

        return [
            'uuid' => $uuid,
            'nama' => $pelanggan['nama'] ?? '',
            'id_pelanggan' => $idPelanggan,
            'bulan_belum' => $bulanBelum,
            'jumlah_bulan' => count($bulanBelum),
            'total_tagihan' => $total,
            'qris' => $qrisPaket['qris'] ?? '',
            'qris_tarif' => $qrisPaket['tarif'] ?? null,
            'qris_paket' => $qrisPaket['paket'] ?? null
        ];
    }

    public function view_konfirmasi_uuid(string $uuid): array
    {
        return $this->db->table('tb_tagihan_konfirmasi')
            ->where('uuid', $uuid)
            ->orderBy('tgl_konfirmasi', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function cek_bukti_bayar(string $namaFile): bool
    {
        return $this->db->table('tb_tagihan_konfirmasi')
            ->where('bukti_bayar', $namaFile)
            ->countAllResults() > 0;
    }

    public function id_urut_konfirmasi(): ?string
    {
        $row = $this->db->table('tb_tagihan_konfirmasi')
            ->selectMax('id_konfirmasi')
            ->get()
            ->getRowArray();

        return $row['id_konfirmasi'] ?? null;
    }

    public function add_konfirmasi_byr(array $data): bool
    {
        return $this->db->table('tb_tagihan_konfirmasi')->insert($data);
    }
}