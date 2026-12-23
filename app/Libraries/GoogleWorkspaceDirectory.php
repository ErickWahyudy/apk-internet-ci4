<?php
// app/Libraries/GoogleWorkspaceDirectory.php

namespace App\Libraries;

use Google\Service\Directory\User as DirectoryUser;
use Google\Service\Directory as DirectoryService;
use Google\Client as GoogleClient;

class GoogleWorkspaceDirectory
{
    private string $serviceAccountJson;
    private string $adminSubject;

    public function __construct(string $serviceAccountJson, string $adminSubject)
    {
        $this->serviceAccountJson = $serviceAccountJson;
        $this->adminSubject = $adminSubject;
    }

    private function client(): GoogleClient
    {
        $client = new GoogleClient();
        $client->setAuthConfig($this->serviceAccountJson);

        // Scope create/read user
        $client->setScopes([
            'https://www.googleapis.com/auth/admin.directory.user',
        ]);

        // Impersonate super admin
        $client->setSubject($this->adminSubject);

        return $client;
    }

    private function service(): DirectoryService
    {
        return new DirectoryService($this->client());
    }

    public function getUser(string $primaryEmail): ?array
    {
        try {
            $u = $this->service()->users->get($primaryEmail);
            return [
                'id' => $u->getId(),
                'primaryEmail' => $u->getPrimaryEmail(),
                'suspended' => (bool) $u->getSuspended(),
            ];
        } catch (\Google\Service\Exception $e) {
            // 404 => user tidak ada
            if ((int) $e->getCode() === 404) {
                return null;
            }
            throw $e;
        }
    }

    public function createUser(array $payload): array
    {
        $user = new DirectoryUser($payload);
        $created = $this->service()->users->insert($user);

        return [
            'id' => $created->getId(),
            'primaryEmail' => $created->getPrimaryEmail(),
        ];
    }
}
