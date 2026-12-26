<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\Admin\AkunAdmin_m;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;
class AkunAdmin extends BaseController
{
    protected AkunAdmin_m $AkunAdmin_m;
    protected string $timezone = 'Asia/Jakarta';
    protected array $levelValid = ['Administrator','Teknisi'];
    public function __construct()
    {
        date_default_timezone_set($this->timezone);
        $this->AkunAdmin_m = new AkunAdmin_m();
        helper(['url','form']);
    }
    private function json(bool $status,string $message,$data = [],int $httpCode = 200): ResponseInterface
    {
        return $this->response->setStatusCode($httpCode)->setJSON([
            'status'=>$status,
            'message'=>$message,
            'data'=>$data
        ]);
    }
    private function dataPermintaan(): array
    {
        $rawBody = trim((string)$this->request->getBody());
        $contentType = strtolower($this->request->getHeaderLine('Content-Type'));
        if ($rawBody !== '' && (strpos($contentType,'application/json') !== false || strpos($rawBody,'{') === 0)) {
            $decoded = json_decode($rawBody,true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
            parse_str($rawBody,$formData);
            if (is_array($formData) && $formData !== []) {
                return $formData;
            }
        }
        $post = $this->request->getPost();
        if (is_array($post) && $post !== []) {
            return $post;
        }
        $rawInput = $this->request->getRawInput();
        if (is_array($rawInput) && $rawInput !== []) {
            return $rawInput;
        }
        return [];
    }
    private function validasi(array $payload,bool $tambah = true): array
    {
        $nama = trim((string)($payload['nama'] ?? ''));
        $username = trim((string)($payload['username'] ?? ''));
        $password = (string)($payload['password'] ?? '');
        $level = trim((string)($payload['level'] ?? ''));
        if ($nama === '') {
            throw new \InvalidArgumentException('Nama admin wajib diisi.');
        }
        if (mb_strlen($nama) > 255) {
            throw new \InvalidArgumentException('Nama admin maksimal 255 karakter.');
        }
        if ($username === '') {
            throw new \InvalidArgumentException('Username wajib diisi.');
        }
        if (mb_strlen($username) > 100) {
            throw new \InvalidArgumentException('Username maksimal 100 karakter.');
        }
        if (!preg_match('/^[a-zA-Z0-9._-]+$/',$username)) {
            throw new \InvalidArgumentException('Username hanya boleh berisi huruf, angka, titik, garis bawah, dan tanda hubung.');
        }
        if ($tambah && trim($password) === '') {
            throw new \InvalidArgumentException('Password wajib diisi.');
        }
        if ($password !== '' && strlen($password) < 8) {
            throw new \InvalidArgumentException('Password minimal 8 karakter.');
        }
        if (!in_array($level,$this->levelValid,true)) {
            throw new \InvalidArgumentException('Hak akses tidak valid.');
        }
        $data = [
            'nama'=>$nama,
            'username'=>$username,
            'level'=>$level
        ];
        if ($password !== '') {
            $data['password'] = password_hash($password,PASSWORD_DEFAULT);
        }
        return $data;
    }
    public function index()
    {
        try {
            return view('admin/akun_admin',[
                'judul'=>'Data Admin'
            ]);
        } catch (Throwable $e) {
            log_message('error','[AkunAdmin::index] '.$e->getMessage());
            return redirect()->back()->with('error','Gagal membuka halaman Akun Admin.');
        }
    }
    public function apiDaftar()
    {
        try {
            return $this->json(true,'Data admin berhasil dimuat.',[
                'admin'=>$this->AkunAdmin_m->daftarAdmin()
            ]);
        } catch (Throwable $e) {
            log_message('error','[AkunAdmin::apiDaftar] '.$e->getMessage());
            return $this->json(false,'Gagal mengambil data admin.',[],500);
        }
    }
    public function apiDetail($id = null)
    {
        try {
            $id = trim((string)$id);
            if ($id === '') {
                return $this->json(false,'ID admin tidak valid.',[],400);
            }
            $data = $this->AkunAdmin_m->detailAdmin($id);
            if (!$data) {
                return $this->json(false,'Data admin tidak ditemukan.',[],404);
            }
            return $this->json(true,'Detail admin berhasil dimuat.',[
                'admin'=>$data
            ]);
        } catch (Throwable $e) {
            log_message('error','[AkunAdmin::apiDetail] '.$e->getMessage());
            return $this->json(false,'Gagal mengambil detail admin.',[],500);
        }
    }
    public function apiSimpan()
    {
        try {
            $payload = $this->dataPermintaan();
            if ($payload === []) {
                return $this->json(false,'Data request kosong.',[],400);
            }
            $data = $this->validasi($payload,true);
            if ($this->AkunAdmin_m->usernameAda($data['username'])) {
                return $this->json(false,'Username sudah digunakan.',[],422);
            }
            if (!$this->AkunAdmin_m->simpanAdmin($data)) {
                return $this->json(false,'Gagal menyimpan akun admin.',500);
            }
            return $this->json(true,'Akun admin berhasil ditambahkan.',[
                'id_pengguna'=>$this->AkunAdmin_m->getInsertID()
            ]);
        } catch (\InvalidArgumentException $e) {
            return $this->json(false,$e->getMessage(),[],422);
        } catch (Throwable $e) {
            log_message('error','[AkunAdmin::apiSimpan] '.$e->getMessage());
            return $this->json(false,'Terjadi kesalahan saat menambahkan admin. Periksa log CI4.',[],500);
        }
    }
    public function apiUbah($id = null)
    {
        try {
            $id = trim((string)$id);
            if ($id === '') {
                return $this->json(false,'ID admin tidak valid.',[],400);
            }
            if (!$this->AkunAdmin_m->adminAda($id)) {
                return $this->json(false,'Data admin tidak ditemukan.',[],404);
            }
            $payload = $this->dataPermintaan();
            if ($payload === []) {
                return $this->json(false,'Data request kosong.',[],400);
            }
            $data = $this->validasi($payload,false);
            if ($this->AkunAdmin_m->usernameAda($data['username'],$id)) {
                return $this->json(false,'Username sudah digunakan admin lain.',[],422);
            }
            if (!$this->AkunAdmin_m->ubahAdmin($id,$data)) {
                return $this->json(false,'Gagal memperbarui akun admin.',500);
            }
            return $this->json(true,'Akun admin berhasil diperbarui.');
        } catch (\InvalidArgumentException $e) {
            return $this->json(false,$e->getMessage(),[],422);
        } catch (Throwable $e) {
            log_message('error','[AkunAdmin::apiUbah] ID='.(string)$id.' | '.$e->getMessage());
            return $this->json(false,'Terjadi kesalahan saat memperbarui admin. Periksa log CI4.',[],500);
        }
    }
    public function apiHapus($id = null)
    {
        try {
            $id = trim((string)$id);
            if ($id === '') {
                return $this->json(false,'ID admin tidak valid.',[],400);
            }
            if (!$this->AkunAdmin_m->adminAda($id)) {
                return $this->json(false,'Data admin tidak ditemukan.',[],404);
            }
            if (!$this->AkunAdmin_m->hapusAdmin($id)) {
                return $this->json(false,'Gagal menghapus akun admin.',500);
            }
            return $this->json(true,'Akun admin berhasil dihapus.');
        } catch (Throwable $e) {
            log_message('error','[AkunAdmin::apiHapus] ID='.(string)$id.' | '.$e->getMessage());
            return $this->json(false,'Terjadi kesalahan saat menghapus admin. Periksa log CI4.',[],500);
        }
    }
}
?>