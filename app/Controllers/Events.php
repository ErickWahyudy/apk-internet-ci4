<?php

namespace App\Controllers;

use App\Models\Events_m;
use App\Models\Pengguna_m;
use CodeIgniter\RESTful\ResourceController;

class Events extends BaseController
{
    public function __construct()
    {
        helper(['form', 'url']);
        $this->pengguna_m = new Pengguna_m();
    }

    public function kalender()
    {
        return view('home/kalender');
    }

    public function api_Hlibur()
    {
        try {
            $tahun = $this->request->getGet('year');
            date_default_timezone_set('Asia/Jakarta');
            if (!$tahun) {
                $tahun = date('Y');
            }
            $url = 'https://api-hari-libur.vercel.app/api?year=' . $tahun;
            $client = \Config\Services::curlrequest();

            $response = $client->request('GET', $url, [
                'timeout' => 120,
                'verify' => false
            ]);
            $data = json_decode($response->getBody(), true);

            // Transform API response to old format
            if (isset($data['data']) && is_array($data['data'])) {
                $transformedData = array_map(function ($item) {
                    return [
                        'date' => $item['date'] ?? '',
                        'name' => $item['description'] ?? ''
                    ];
                }, $data['data']);

                return $this->response->setJSON($transformedData);
            }

            return $this->response->setJSON($data);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal mengambil data hari libur: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    public function event_today_count()
    {
        $model = new Events_m();
        $count = $model->event_today_count();

        return $this->response->setJSON(['count' => $count]);
    }

    public function event_get_all()
    {
        $year = $this->request->getGet('year');

        $model = new Events_m();
        $events = $model->getAllEvents($year);
        $result = [];
        foreach ($events as $e) {
            $result[] = [
                'id' => $e['id'],
                'id_pengguna' => $e['id_pengguna'],
                'nama' => $e['nama'] ?? '',
                'keterangan' => $e['keterangan'] ?? '',
                'title' => $e['title'],
                'location' => $e['location'],
                'description' => $e['description'],
                'start' => $e['start_date'],
                'end' => $e['end_date'],
                'start_time' => $e['start_time'] ?? '',
                'end_time' => $e['end_time'] ?? '',
                'color' => $e['color'],
                'allDay' => (bool) $e['all_day']
            ];
        }
        return $this->response->setJSON($result);
    }

    public function event_add()
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Method Not Allowed'])->setStatusCode(405);
        }
        $data = $this->request->getJSON(true);
        $model = new Events_m();
        $event = [
            'title' => $data['title'],
            'location' => $data['location'],
            'description' => $data['description'] ?? null,
            'id_pengguna' => session()->get('id_pengguna') ?? 0,
            'start_date' => $data['start'],
            'end_date' => $data['end'] ?? null,
            'start_time' => $data['start_time'] ?? null,
            'end_time' => $data['end_time'] ?? null,
            'all_day' => !empty($data['allDay']) ? 1 : 0,
            'color' => $data['color'] ?? '#3788d8',
        ];
        $model->insert($event);
        $event['id'] = $model->getInsertID();
        return $this->response->setJSON(['status' => 'success', 'event' => $event]);
    }

    // Tambahkan fungsi update event (EDIT ACARA)

    public function event_update($id = null)
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Method Not Allowed'])->setStatusCode(405);
        }
        $data = $this->request->getJSON(true);
        if (!$id) {
            $id = $data['id'] ?? null;
        }
        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ID event harus ada'])->setStatusCode(400);
        }

        $model = new Events_m();
        $event = [
            'title' => $data['title'],
            'location' => $data['location'],
            'description' => $data['description'] ?? null,
            'start_date' => $data['start'],
            'end_date' => $data['end'] ?? null,
            'start_time' => $data['start_time'] ?? null,
            'end_time' => $data['end_time'] ?? null,
            'all_day' => !empty($data['allDay']) ? 1 : 0,
            'color' => $data['color'] ?? '#3788d8',
        ];
        $result = $model->update($id, $event);
        if ($result !== false) {
            return $this->response->setJSON(['status' => 'success', 'event' => $event]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal update event'])->setStatusCode(500);
        }
    }

    public function event_delete($id = null)
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Method Not Allowed'])->setStatusCode(405);
        }
        $model = new \App\Models\Events_m();
        if ($model->deleteEvent($id)) {
            return $this->response->setJSON(['status' => 'success']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menghapus event'])->setStatusCode(500);
        }
    }

    public function kirimNotifikasi()
    {
        $eventModel = new Events_m();

        $today = date('Y-m-d');

        // Ambil semua event hari ini
        $events = $eventModel
            ->groupStart()
            ->groupStart()
            ->where('start_date <=', $today)
            ->where('end_date >=', $today)
            ->groupEnd()
            ->orGroupStart()
            ->where('start_date', $today)
            ->groupStart()
            ->where('end_date', null)
            ->orWhere('end_date', '')
            ->groupEnd()
            ->groupEnd()
            ->groupEnd()
            ->findAll();

        $totalEmailDikirim = 0;
        foreach ($events as $event) {
            // Ambil data pengguna yang terkait dengan event ini
            $user = $this->pengguna_m->view_id($event['id_pengguna']);
            if (!$user || empty($user['email'])) {
                continue;  // Lewati jika tidak ada pengguna atau email tidak tersedia
            }

            // Susun isi email dinamis
            $content = "<h3>Pengingat Event Hari Ini</h3>
            <table style='font-size:15px; border-collapse:collapse;'>";

            // Judul
            $content .= "<tr>
                <td style='vertical-align:top;'><b>Judul</b></td>
                <td style='vertical-align:top;'>: " . esc($event['title']) . '</td>
            </tr>';

            // Lokasi
            if (!empty($event['location'])) {
                $content .= "<tr>
                    <td style='vertical-align:top;'><b>Lokasi</b></td>
                    <td style='vertical-align:top;'>: " . esc($event['location']) . '</td>
                </tr>';
            }

            // Deskripsi
            if (!empty($event['description'])) {
                $content .= "<tr>
                    <td style='vertical-align:top;'><b>Deskripsi</b></td>
                    <td style='vertical-align:top;'>: " . esc($event['description']) . '</td>
                </tr>';
            }

            // Tanggal Mulai
            $content .= "<tr>
                <td style='vertical-align:top;'><b>Tanggal Mulai</b></td>
                <td style='vertical-align:top;'>: " . date('d-m-Y', strtotime($event['start_date'])) . '</td>
            </tr>';

            // Tanggal Selesai
            if (!empty($event['end_date']) && $event['end_date'] != $event['start_date']) {
                $content .= "<tr>
                    <td style='vertical-align:top;'><b>Tanggal Selesai</b></td>
                    <td style='vertical-align:top;'>: " . date('d-m-Y', strtotime($event['end_date'])) . '</td>
                </tr>';
            }

            // Jam Mulai
            if (!empty($event['start_time'])) {
                $content .= "<tr>
                    <td style='vertical-align:top;'><b>Jam Mulai</b></td>
                    <td style='vertical-align:top;'>: " . esc($event['start_time']) . '</td>
                </tr>';
            }

            // Jam Selesai
            if (!empty($event['end_time'])) {
                $content .= "<tr>
                    <td style='vertical-align:top;'><b>Jam Selesai</b></td>
                    <td style='vertical-align:top;'>: " . esc($event['end_time']) . '</td>
                </tr>';
            }

            $content .= "</table>
            <div style='margin-top:20px;font-size:13px;'>
                <i>Pesan ini dikirim otomatis oleh sistem. Mohon tidak membalas email ini.</i>
            </div>";

            // Konfigurasi SMTP
            $emailConfig = [
                'protocol' => 'smtp',
                'SMTPHost' => 'smtp.kassandra.my.id',
                'SMTPUser' => 'erik@kassandra.my.id',
                'SMTPPass' => '085erik@iwan',
                'SMTPPort' => 465,
                'SMTPCrypto' => 'ssl',
                'mailType' => 'html',
                'charset' => 'utf-8',
                'newline' => "\r\n",
                'validate' => true,
            ];
            $emailService = \Config\Services::email($emailConfig);

            $nama_pengirim = 'SIPUSDA UMPO';
            $subject = 'Pengingat Event Kalender Hari Ini';

            $emailService->setTo($user['email']);
            $emailService->setFrom('erik@kassandra.my.id', $nama_pengirim);
            $emailService->setSubject($subject);
            $emailService->setMessage($content);

            if ($emailService->send()) {
                $totalEmailDikirim++;
            }
            // else: bisa tambahkan logging error email jika perlu
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => "Email notifikasi telah dikirim ke $totalEmailDikirim event hari ini."
        ]);
    }
}
