<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail = 'noreply_kinerja@umpo.ac.id';  // email pengirim Anda
    public string $fromName = 'APPS UMPO';  // nama pengirim Anda
    public string $recipients = '';

    /**
     * The "user agent"
     */
    public string $userAgent = 'CodeIgniter';

    /**
     * Gunakan SMTP untuk pengiriman yang lebih andal.
     * Pilihan: 'smtp', 'sendmail', atau 'mail'
     */
    public string $protocol = 'smtp';

    /**
     * Path sendmail jika memakai 'sendmail'
     */
    public string $mailPath = '/usr/sbin/sendmail';

    /**
     * Alamat server SMTP
     * Contoh:
     * - Gmail/Workspace: smtp.gmail.com
     * - Office365: smtp.office365.com
     * - cPanel: mail.yourdomain.com
     */
    public string $SMTPHost = 'smtp.gmail.com';

    /**
     * Kredensial SMTP
     * Untuk Gmail/Workspace, gunakan App Password (bukan password biasa)
     */
    public string $SMTPUser = 'noreply_kinerja@umpo.ac.id';  // akun SMTP Anda

    public string $SMTPPass = 'hhunxjfszdgtpzva';  // password/app password Anda

    /**
     * Port SMTP
     * - TLS: 587
     * - SSL: 465
     */
    public int $SMTPPort = 587;

    /**
     * Timeout koneksi (detik)
     */
    public int $SMTPTimeout = 10;

    /**
     * Enable persistent SMTP connections (opsional)
     */
    public bool $SMTPKeepAlive = false;

    /**
     * Enkripsi SMTP: 'tls' atau 'ssl'
     */
    public string $SMTPCrypto = 'tls';

    /**
     * Word-wrap
     */
    public bool $wordWrap = true;

    /**
     * Character count to wrap at
     */
    public int $wrapChars = 76;

    /**
     * Type of mail, either 'text' or 'html'
     */
    public string $mailType = 'html';

    /**
     * Character set (utf-8, iso-8859-1, etc.)
     */
    public string $charset = 'utf-8';

    /**
     * Whether to validate the email address
     */
    public bool $validate = true;

    /**
     * Email Priority. 1 = highest. 5 = lowest. 3 = normal
     */
    public int $priority = 3;

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     */
    public string $CRLF = "\r\n";

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     */
    public string $newline = "\r\n";

    /**
     * Enable BCC Batch Mode.
     */
    public bool $BCCBatchMode = false;

    /**
     * Number of emails in each BCC batch
     */
    public int $BCCBatchSize = 200;

    /**
     * Enable notify message from server
     */
    public bool $DSN = false;
}
