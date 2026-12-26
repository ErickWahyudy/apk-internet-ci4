<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\Admin\BackupDatabase_m;
use Throwable;
class BackupDatabase extends BaseController
{
    protected $BackupDatabase_m;
    public function __construct()
    {
        date_default_timezone_set('Asia/Jakarta');
        $this->BackupDatabase_m = new BackupDatabase_m();
        helper(['url']);
    }
    public function index()
    {
        return view('admin/backup_database');
    }
    private function jsonResponse($status, $message, $data = null, $httpCode = 200)
    {
        return $this->response->setStatusCode($httpCode)->setJSON([
            'status' => $status,
            'message' => $message,
            'data' => $data
        ]);
    }
    public function apiDaftar()
    {
        try {
            return $this->jsonResponse('success', 'Daftar backup database berhasil dimuat.', $this->BackupDatabase_m->daftarBackup());
        } catch (Throwable $e) {
            log_message('error', 'BackupDatabase apiDaftar: ' . $e->getMessage());
            return $this->jsonResponse('error', 'Gagal memuat daftar backup database.', null, 500);
        }
    }
    public function apiBuat()
    {
        try {
            $result = $this->BackupDatabase_m->buatBackup();
            return $this->jsonResponse('success', 'Backup database berhasil dibuat.', $result, 201);
        } catch (Throwable $e) {
            log_message('error', 'BackupDatabase apiBuat: ' . $e->getMessage());
            return $this->jsonResponse('error', 'Backup database gagal: ' . $e->getMessage(), null, 500);
        }
    }
    public function apiUnduh($filename = '')
    {
        try {
            $path = $this->BackupDatabase_m->pathBackup($filename);
            if (!$path) {
                return $this->jsonResponse('error', 'File backup tidak ditemukan.', null, 404);
            }
            return $this->response->download($path, null)->setFileName(basename($path));
        } catch (Throwable $e) {
            log_message('error', 'BackupDatabase apiUnduh: ' . $e->getMessage());
            return $this->jsonResponse('error', 'Gagal mengunduh file backup.', null, 500);
        }
    }
    public function apiHapus($filename = '')
    {
        try {
            if (!$this->BackupDatabase_m->hapusBackup($filename)) {
                return $this->jsonResponse('error', 'File backup tidak ditemukan atau gagal dihapus.', null, 404);
            }
            return $this->jsonResponse('success', 'File backup berhasil dihapus.');
        } catch (Throwable $e) {
            log_message('error', 'BackupDatabase apiHapus: ' . $e->getMessage());
            return $this->jsonResponse('error', 'Gagal menghapus file backup.', null, 500);
        }
    }
}