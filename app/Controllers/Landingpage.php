<?php
namespace App\Controllers;
use App\Models\Admin\Feedback_m;
use CodeIgniter\API\ResponseTrait;
use Config\Database;
class Landingpage extends BaseController
{
    use ResponseTrait;
    protected $feedbackModel;
    protected $bot_token;
    protected $chat_id;
    protected $db;
    public function __construct()
    {
        date_default_timezone_set('Asia/Jakarta');
        $this->feedbackModel = new Feedback_m();
        $this->db = Database::connect();
        $this->bot_token = '1306451202:AAHguI0JNC-YbiH-WWtKOFbUZD1klCqigjE';
        $this->chat_id = '-1001769208109';
    }
    public function index()
    {
        $data = [
            'judul' => 'KASSANDRA WIFI',
            'data' => $this->feedbackModel->view(),
            'biaya_asli' => $this->db->table('tb_promo')->limit(1)->get()->getResultArray()
        ];
        return view('landingpage/landingpage', $data);
    }
    public function about()
    {
        $data = [
            'judul' => 'About',
            'data' => $this->feedbackModel->view(),
            'biaya_asli' => $this->db->table('tb_promo')->limit(1)->get()->getResultArray()
        ];
        return view('landingpage/about', $data);
    }
    public function contact()
    {
        return view('landingpage/contact', [
            'judul' => 'Contact'
        ]);
    }
    public function kirim_pesan()
    {
        if (strtoupper($this->request->getMethod()) !== 'POST' || !$this->request->isAJAX()) {
            return $this->response->setStatusCode(404)->setBody('Not Found');
        }
        $nama = trim((string) $this->request->getPost('nama'));
        $no_hp = trim((string) $this->request->getPost('no_hp'));
        $alamat = trim((string) $this->request->getPost('alamat'));
        $pesan = trim((string) $this->request->getPost('pesan'));
        if ($nama === '' || $no_hp === '' || $alamat === '' || $pesan === '') {
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Semua kolom wajib diisi.'
            ], 400);
        }
        if (mb_strlen($nama) > 100 || mb_strlen($alamat) > 500 || mb_strlen($pesan) > 4000) {
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Data yang dimasukkan terlalu panjang.'
            ], 400);
        }
        $no_hp = preg_replace('/[\s().-]+/', '', $no_hp);
        if (strpos($no_hp, '+') === 0) {
            $no_hp = substr($no_hp, 1);
        }
        if (!preg_match('/^(?:62|0)[0-9]{8,14}$/', $no_hp)) {
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Nomor WhatsApp tidak valid. Contoh: 6284474228 atau 081234567890.'
            ], 400);
        }
        if ($this->bot_token === '' || $this->chat_id === '') {
            log_message('error', 'Token atau Chat ID Telegram belum dikonfigurasi.');
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Layanan pengiriman pesan belum tersedia.'
            ], 500);
        }
        $escape = static function ($value) {
            return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };
        $text = "<b>📩 PESAN BARU WEBSITE KASSANDRA WIFI</b>\n\n";
        $text .= "👤 <b>Nama:</b> " . $escape($nama) . "\n";
        $text .= "📱 <b>Nomor HP / WA:</b> " . $escape($no_hp) . "\n";
        $text .= "📍 <b>Alamat:</b> " . $escape($alamat) . "\n";
        $text .= "💬 <b>Pesan:</b>\n" . $escape($pesan) . "\n\n";
        $text .= "🕒 <b>Waktu:</b> " . date('d-m-Y H:i:s');
        $url = 'https://api.telegram.org/bot' . $this->bot_token . '/sendMessage';
        $postData = [
            'chat_id' => $this->chat_id,
            'text' => $text,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true
        ];
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postData,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2
        ]);
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($response === false || $httpCode !== 200) {
            log_message('error', 'Telegram gagal: ' . $curlError . ' | HTTP: ' . $httpCode);
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Pesan gagal dikirim. Silakan coba kembali.'
            ], 500);
        }
        $result = json_decode($response, true);
        if (!is_array($result) || empty($result['ok'])) {
            log_message('error', 'Telegram API error: ' . $response);
            return $this->jsonResponse([
                'status' => false,
                'message' => 'Telegram tidak dapat menerima pesan saat ini.'
            ], 500);
        }
        return $this->jsonResponse([
            'status' => true,
            'message' => 'Pesan Anda berhasil dikirim. Terima kasih telah menghubungi Kassandra WiFi.'
        ]);
    }
    private function jsonResponse(array $data, int $httpCode = 200)
    {
        $data['csrf_name'] = csrf_token();
        $data['csrf_hash'] = csrf_hash();
        return $this->response
            ->setStatusCode($httpCode)
            ->setContentType('application/json')
            ->setJSON($data);
    }
    public function feature()
    {
        return view('landingpage/feature', [
            'judul' => 'Feature'
        ]);
    }
    public function project()
    {
        return view('landingpage/project', [
            'judul' => 'Project'
        ]);
    }
    public function prices()
    {
        return view('landingpage/prices', [
            'judul' => 'Paket Internet'
        ]);
    }
    public function speedtest()
    {
        return view('landingpage/speedtest', [
            'judul' => 'Speedtest'
        ]);
    }
    public function team()
    {
        return view('landingpage/team', [
            'judul' => 'Team'
        ]);
    }
    public function testimonial()
    {
        return view('landingpage/testimonial', [
            'judul' => 'Testimonial'
        ]);
    }
    public function pon()
    {
        return view('landingpage/pon', [
            'judul' => 'PON'
        ]);
    }
    public function lapor()
    {
        return view('landingpage/lapor', [
            'judul' => 'lapor'
        ]);
    }
    public function feedback($value = '')
    {
        $data = [
            'judul' => 'Data Tagihan Lain',
            'data' => $this->feedbackModel->view()
        ];
        return view('landingpage/feedback', $data);
    }
}