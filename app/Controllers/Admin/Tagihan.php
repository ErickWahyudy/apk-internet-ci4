<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\Tagihan_m;
use Throwable;

class Tagihan extends BaseController
{
    protected $tagihanModel;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->tagihanModel = new Tagihan_m();
    }

    public function buat()
    {
        try {
            return view('admin/tagihan_buat', [
                'judul' => 'Buat Tagihan Bulanan',
                'bulan' => $this->tagihanModel->daftarBulan(),
                'data' => $this->tagihanModel->daftarPelangganAktif(),
                'tahun' => date('Y'),
                'bulan_sekarang' => date('m')
            ]);
        } catch (Throwable $e) {
            log_message('error', 'Tagihan buat: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Gagal memuat data pelanggan dan bulan.');
        }
    }

    private function json(bool $status, string $message, array $data = [], int $code = 200)
    {
        return $this->response
            ->setStatusCode($code)
            ->setJSON([
                'status' => $status,
                'message' => $message,
                'data' => $data
            ]);
    }

    private function requestData(): array
    {
        $contentType = strtolower(
            trim(explode(';', $this->request->getHeaderLine('Content-Type'))[0])
        );

        if ($contentType === 'application/json') {
            $body = $this->request->getBody();

            if ($body === '') {
                return [];
            }

            $json = json_decode($body, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \InvalidArgumentException('Format JSON tidak valid.');
            }

            return is_array($json) ? $json : [];
        }

        $post = $this->request->getPost();

        if (is_array($post) && !empty($post)) {
            return $post;
        }

        $body = $this->request->getBody();

        if ($body !== '') {
            $parsed = [];
            parse_str($body, $parsed);

            if (is_array($parsed) && !empty($parsed)) {
                return $parsed;
            }
        }

        return [];
    }

    public function apiBuat()
    {
        try {
            $data = $this->requestData();

            $bulan = (int) ($data['bulan'] ?? 0);
            $tahun = (int) ($data['tahun'] ?? 0);
            $idPelanggan = $data['id_pelanggan'] ?? [];
            $tarif = $data['tarif'] ?? [];

            if ($bulan < 1 || $bulan > 12) {
                return $this->json(false, 'Bulan tagihan tidak valid.', [], 422);
            }

            if ($tahun < 2000 || $tahun > 2100) {
                return $this->json(false, 'Tahun tagihan tidak valid.', [], 422);
            }

            if (!is_array($idPelanggan) || empty($idPelanggan)) {
                return $this->json(false, 'Tidak ada pelanggan yang dipilih untuk dibuatkan tagihan.', [], 422);
            }

            if (!is_array($tarif) || count($idPelanggan) !== count($tarif)) {
                return $this->json(false, 'Data tarif pelanggan tidak sesuai.', [], 422);
            }

            $db = $this->tagihanModel->getDatabase();
            $db->transBegin();

            $berhasil = 0;
            $duplikat = 0;
            $gagal = 0;

            foreach ($idPelanggan as $index => $id) {
                $id = trim((string) $id);
                $nilaiTarif = $tarif[$index] ?? null;

                if ($id === '' || !is_numeric($nilaiTarif) || (float) $nilaiTarif < 0) {
                    $gagal++;
                    continue;
                }

                if ($this->tagihanModel->cekTagihanPelanggan($id, $bulan, $tahun)) {
                    $duplikat++;
                    continue;
                }

                $insert = [
                    'id_pelanggan' => $id,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'tagihan' => (float) $nilaiTarif,
                    'uuid' => $this->tagihanModel->buatUuid()
                ];

                if ($this->tagihanModel->buatTagihan($insert)) {
                    $berhasil++;
                } else {
                    $gagal++;
                    log_message('error', 'Gagal insert tagihan pelanggan ' . $id);
                }
            }

            if ($db->transStatus() === false || $gagal > 0) {
                $db->transRollback();

                return $this->json(
                    false,
                    'Pembuatan tagihan gagal. Transaksi dibatalkan.',
                    [
                        'berhasil' => 0,
                        'duplikat' => $duplikat,
                        'gagal' => $gagal
                    ],
                    500
                );
            }

            $db->transCommit();

            return $this->json(
                true,
                'Proses pembuatan tagihan selesai.',
                [
                    'berhasil' => $berhasil,
                    'duplikat' => $duplikat,
                    'gagal' => $gagal,
                    'bulan' => $bulan,
                    'tahun' => $tahun
                ]
            );
        } catch (\InvalidArgumentException $e) {
            return $this->json(false, $e->getMessage(), [], 422);
        } catch (Throwable $e) {
            log_message('error', 'Tagihan apiBuat: ' . $e->getMessage());

            return $this->json(
                false,
                'Terjadi kesalahan saat membuat tagihan bulanan.',
                [],
                500
            );
        }
    }
}