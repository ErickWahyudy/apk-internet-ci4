<?php
// app/Config/GoogleWorkspace.php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class GoogleWorkspace extends BaseConfig
{
    // Path JSON key service account
    public string $serviceAccountJson = WRITEPATH . 'keys/google-sa.json';

    // Email Super Admin untuk impersonation (Domain-Wide Delegation)
    public string $adminSubjectEmail = 'admin@umpo.ac.id';

    // Domain mahasiswa
    public string $studentDomain = 'student.umpo.ac.id';

    // OU default (optional). Kosongkan jika tidak dipakai.
    public string $orgUnitPathStudents = '/Students';

    // Password default (opsional). Jika kosong, controller akan generate.
    public string $defaultPasswordPrefix = 'UMPO@';
}
