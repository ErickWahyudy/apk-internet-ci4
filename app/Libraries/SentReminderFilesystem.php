<?php

namespace App\Libraries;

/**
 * Registry sederhana untuk menandai event "sudah dikirim hari ini" tanpa database.
 * Menggunakan file flag per key yang disimpan di WRITEPATH/sent_reminder/YYYYMMDD/.
 */
class SentReminderFilesystem
{
    protected string $baseDir;

    public function __construct(?string $baseDir = null)
    {
        $this->baseDir = $baseDir ?? (WRITEPATH . 'sent_reminder');
        if (!is_dir($this->baseDir)) {
            @mkdir($this->baseDir, 0775, true);
        }
    }

    public static function makeKey(int $userId, int $thnId, ?int $month, ?int $year, string $type): string
    {
        // Bentuk key deterministik: user-thn-bulan-tahun-tipe
        return implode('-', [$userId, $thnId, $month ?? 'null', $year ?? 'null', $type]);
    }

    protected function pathForToday(string $key): string
    {
        $dateDir = $this->baseDir . DIRECTORY_SEPARATOR . date('Ymd');
        if (!is_dir($dateDir)) {
            @mkdir($dateDir, 0775, true);
        }
        return $dateDir . DIRECTORY_SEPARATOR . $key . '.flag';
    }

    public function hasSentToday(string $key): bool
    {
        return is_file($this->pathForToday($key));
    }

    /**
     * Tandai "sudah dikirim hari ini".
     * Pakai fopen mode 'x' agar atomic: jika file sudah ada → gagal buat (return false).
     */
    public function markSentToday(string $key): bool
    {
        $path = $this->pathForToday($key);
        $h = @fopen($path, 'x');  // create exclusively
        if ($h === false) {
            return false;  // sudah ada
        }
        fclose($h);
        return true;
    }
}
