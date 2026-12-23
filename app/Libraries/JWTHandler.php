<?php
namespace App\Libraries;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
class JWTHandler
{
    private string $secretKey;
    private string $algorithm;
    public function __construct()
    {
        $this->secretKey = (string) env('JWT_SECRET_KEY', 'zPgABdIFZqDrRMs9QymQ2Mq3IxHuDLSLFH2XFJ+iXuc=');
        $this->algorithm = (string) env('JWT_ALG', 'HS256');
    }
    public function generateAccessToken(array $data): string
    {
        if ($this->secretKey === '') {
            throw new \RuntimeException('JWT_SECRET_KEY belum dikonfigurasi di .env');
        }
        $now = time();
        return JWT::encode([
            'iat' => $now,
            'nbf' => $now,
            'exp' => $now + 4 * 60 * 60,
            'type' => 'access',
            'data' => $data
        ], $this->secretKey, $this->algorithm);
    }
    public function decodeToken(string $token): ?\stdClass
    {
        try {
            if ($this->secretKey === '') {
                return null;
            }
            return JWT::decode($token, new Key($this->secretKey, $this->algorithm));
        } catch (\Throwable $e) {
            log_message('warning', 'JWT decode gagal: {message}', ['message' => $e->getMessage()]);
            return null;
        }
    }
}