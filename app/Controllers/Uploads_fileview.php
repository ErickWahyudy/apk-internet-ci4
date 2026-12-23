<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Mimes;

class Uploads_fileview extends Controller
{
    public function show(string $folder, string $path)
    {
        // folder hanya boleh huruf/angka/underscore/dash
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $folder)) {
            return $this->response->setStatusCode(404);
        }

        // cegah traversal di path
        $path = str_replace(['..', '\\'], ['', '/'], $path);
        $path = ltrim($path, '/');

        $uploadsRoot = rtrim(WRITEPATH . 'uploads', DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $baseDir = $uploadsRoot . $folder . DIRECTORY_SEPARATOR;

        $realUploadsRoot = realpath($uploadsRoot);
        $realBaseDir = realpath($baseDir);

        // folder harus benar-benar ada dan berada dalam WRITEPATH/uploads
        if ($realUploadsRoot === false || $realBaseDir === false) {
            return $this->response->setStatusCode(404);
        }
        if (strncmp($realBaseDir, $realUploadsRoot, strlen($realUploadsRoot)) !== 0) {
            return $this->response->setStatusCode(404);
        }

        $fullPath = $realBaseDir . DIRECTORY_SEPARATOR . $path;
        $realFile = realpath($fullPath);

        // file harus berada di dalam folder target
        if ($realFile === false || strncmp($realFile, $realBaseDir, strlen($realBaseDir)) !== 0) {
            return $this->response->setStatusCode(404);
        }

        if (!is_file($realFile) || !is_readable($realFile)) {
            return $this->response->setStatusCode(404);
        }

        // Deteksi MIME tanpa bergantung pada mime_content_type()
        $ext = strtolower(pathinfo($realFile, PATHINFO_EXTENSION));
        $mime = Mimes::guessTypeFromExtension($ext) ?: 'application/octet-stream';

        // Fallback jika fileinfo tersedia, pakai hasil yang lebih akurat
        if (class_exists(\finfo::class)) {
            $fi = new \finfo(FILEINFO_MIME_TYPE);
            $detected = $fi->file($realFile);
            if (is_string($detected) && $detected !== '') {
                $mime = $detected;
            }
        }

        $filename = basename($realFile);

        return $this
            ->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->setHeader('Content-Length', (string) filesize($realFile))
            ->setBody(file_get_contents($realFile));
    }
}
