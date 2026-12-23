<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Session\Handlers\BaseHandler;
use CodeIgniter\Session\Handlers\FileHandler;

class Session extends BaseConfig
{
    /**
     * @phpstan-var class-string<BaseHandler>
     */
    public string $driver = FileHandler::class;

    public string $cookieName = 'sso_server_session';

    public string $cookiePath = '/';

    public string $cookieDomain = '';

    public bool $cookieSecure = false;

    public bool $cookieHTTPOnly = true;

    /**
     * Disarankan selaras dengan masa berlaku JWT (6 jam),
     * agar tidak ada anomali ketika ada halaman yang hanya bergantung pada CI session.
     * Tidak wajib, tapi recommended.
     */
    public int $expiration = 6 * 60 * 60;  // 6 hours

    public string $savePath = WRITEPATH . 'session';

    public bool $matchIP = false;

    public int $timeToUpdate = 300;

    /**
     * Sebaiknya true untuk keamanan (hindari session fixation)
     */
    public bool $regenerateDestroy = true;

    public ?string $DBGroup = null;
}
