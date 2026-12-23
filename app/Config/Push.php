<?php

namespace App\Config;

use CodeIgniter\Config\BaseConfig;

class Push extends BaseConfig
{
    /**
     * Jika Anda tidak ingin pakai .env, isi nilai default di sini.
     * Bisa pakai path absolut atau gunakan WRITEPATH untuk path relatif.
     */
    public string $fcmProjectId = 'apps-umpo';

    // Rekomendasi simpan di writable/credentials/*.json
    public string $googleApplicationCredentials = WRITEPATH . 'credentials/apps-umpo.json';
}
