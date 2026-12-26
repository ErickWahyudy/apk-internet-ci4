<?php
namespace App\Models\Admin;
use CodeIgniter\Model;
use Config\Database;
use RuntimeException;
use Throwable;
class BackupDatabase_m extends Model
{
    protected $DBGroup = 'apk_internet';
    protected $table = '';
    protected $primaryKey = '';
    protected $returnType = 'array';
    protected $allowedFields = [];
    protected $backupPath;
    public function __construct()
    {
        parent::__construct();
        $this->backupPath = WRITEPATH . 'backups/database';
    }
    private function getDatabaseConfig(): array
    {
        $config = config('Database');
        $group = 'apk_internet';
        $dbConfig = $config->{$group} ?? $config->default ?? null;
        if (is_object($dbConfig)) {
            $dbConfig = (array) $dbConfig;
        }
        if (!is_array($dbConfig)) {
            throw new RuntimeException('Konfigurasi database group apk_internet tidak ditemukan di app/Config/Database.php.');
        }
        $hostname = trim((string) ($dbConfig['hostname'] ?? ''));
        $username = trim((string) ($dbConfig['username'] ?? ''));
        $password = (string) ($dbConfig['password'] ?? '');
        $database = trim((string) ($dbConfig['database'] ?? ''));
        $port = (int) ($dbConfig['port'] ?? 3306);
        if ($hostname === '' || $username === '' || $database === '') {
            throw new RuntimeException('Konfigurasi database belum lengkap. Periksa hostname, username, dan database pada app/Config/Database.php group apk_internet.');
        }
        return [
            'hostname' => $hostname,
            'username' => $username,
            'password' => $password,
            'database' => $database,
            'port' => $port,
        ];
    }
    private function ensureBackupDirectory(): void
    {
        if (!is_dir($this->backupPath)) {
            if (!mkdir($this->backupPath, 0755, true) && !is_dir($this->backupPath)) {
                throw new RuntimeException('Folder backup database gagal dibuat.');
            }
        }
        if (!is_writable($this->backupPath)) {
            throw new RuntimeException('Folder backup database tidak memiliki izin tulis.');
        }
    }
    private function findMysqldump(): string
    {
        $configuredPath = getenv('MYSQLDUMP_PATH');
        if ($configuredPath && is_file($configuredPath)) {
            return $configuredPath;
        }
        $candidates = [
            'C:/xampp/mysql/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.30-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.31-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.32-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.33-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.34-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.35-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.36-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.37-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.38-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.39-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.40-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.41-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.42-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.43-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.44-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.45-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.46-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.47-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.48-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.49-winx64/bin/mysqldump.exe',
            'C:/laragon/bin/mysql/mysql-8.0.50-winx64/bin/mysqldump.exe',
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
            '/opt/homebrew/bin/mysqldump',
        ];
        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }
        $command = PHP_OS_FAMILY === 'Windows' ? 'where mysqldump' : 'which mysqldump';
        $output = [];
        $resultCode = 1;
        exec($command, $output, $resultCode);
        if ($resultCode === 0 && !empty($output[0]) && is_file(trim($output[0]))) {
            return trim($output[0]);
        }
        throw new RuntimeException('Program mysqldump tidak ditemukan. Install MySQL/MariaDB client atau atur MYSQLDUMP_PATH.');
    }
    public function daftarBackup(): array
    {
        $this->ensureBackupDirectory();
        $files = glob($this->backupPath . DIRECTORY_SEPARATOR . '*.sql');
        if ($files === false) {
            return [];
        }
        $result = [];
        foreach ($files as $file) {
            if (!is_file($file)) {
                continue;
            }
            $result[] = [
                'nama_file' => basename($file),
                'ukuran' => filesize($file),
                'tanggal' => date('Y-m-d H:i:s', filemtime($file)),
                'ukuran_format' => $this->formatBytes((int) filesize($file)),
            ];
        }
        usort($result, static function ($a, $b) {
            return strcmp($b['tanggal'], $a['tanggal']);
        });
        return $result;
    }
    public function buatBackup(): array
    {
        $this->ensureBackupDirectory();
        $dbConfig = $this->getDatabaseConfig();
        $mysqldump = $this->findMysqldump();
        $safeDatabase = preg_replace('/[^a-zA-Z0-9_-]/', '_', $dbConfig['database']);
        $filename = 'backup_' . $safeDatabase . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.sql';
        $filepath = $this->backupPath . DIRECTORY_SEPARATOR . $filename;
        $command = [
            $mysqldump,
            '--host=' . $dbConfig['hostname'],
            '--port=' . $dbConfig['port'],
            '--user=' . $dbConfig['username'],
            '--single-transaction',
            '--quick',
            '--routines',
            '--triggers',
            '--events',
            '--add-drop-table',
            '--default-character-set=utf8mb4',
            '--databases',
            $dbConfig['database'],
        ];
        if ($dbConfig['password'] !== '') {
            $command[] = '--password=' . $dbConfig['password'];
        }
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['file', $filepath, 'w'],
            2 => ['pipe', 'w'],
        ];
        $process = proc_open($command, $descriptors, $pipes);
        if (!is_resource($process)) {
            throw new RuntimeException('Proses mysqldump gagal dijalankan.');
        }
        fclose($pipes[0]);
        $errorOutput = stream_get_contents($pipes[2]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);
        if ($exitCode !== 0 || !is_file($filepath) || filesize($filepath) < 10) {
            if (is_file($filepath)) {
                unlink($filepath);
            }
            throw new RuntimeException('Backup database gagal: ' . trim((string) $errorOutput));
        }
        return [
            'nama_file' => $filename,
            'ukuran' => filesize($filepath),
            'ukuran_format' => $this->formatBytes((int) filesize($filepath)),
            'tanggal' => date('Y-m-d H:i:s', filemtime($filepath)),
            'message' => 'Backup database berhasil dibuat.',
        ];
    }
    public function getPathBackup(string $filename): string
    {
        $filename = basename($filename);
        if ($filename === '' || !preg_match('/^backup_[a-zA-Z0-9_-]+_[0-9]{8}_[0-9]{6}_[a-f0-9]+\.sql$/', $filename)) {
            throw new RuntimeException('Nama file backup tidak valid.');
        }
        $filepath = $this->backupPath . DIRECTORY_SEPARATOR . $filename;
        if (!is_file($filepath)) {
            throw new RuntimeException('File backup tidak ditemukan.');
        }
        return $filepath;
    }
    public function hapusBackup(string $filename): bool
    {
        $filepath = $this->getPathBackup($filename);
        if (!unlink($filepath)) {
            throw new RuntimeException('File backup gagal dihapus.');
        }
        return true;
    }
    private function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $index = 0;
        $size = (float) $bytes;
        while ($size >= 1024 && $index < count($units) - 1) {
            $size /= 1024;
            $index++;
        }
        return round($size, 2) . ' ' . $units[$index];
    }
}