<?php

namespace App\Services;

use App\Models\User;
use RuntimeException;

class JwtService
{
    private string $secret;
    private int $ttl;

    public function __construct(?string $secret = null, ?int $ttl = null)
    {
        $this->secret = (string) ($secret ?? config('jwt.secret'));
        $this->ttl = (int) ($ttl ?? config('jwt.ttl', 7200));

        if ($this->secret === '') {
            throw new RuntimeException('JWT secret belum dikonfigurasi.');
        }
    }

    /**
     * Membuat JWT (RFC 7519, HS256) untuk pengguna terautentikasi.
     */
    public function generateToken(User $user, ?int $ttlOverride = null): string
    {
        $now = time();
        $ttl = $ttlOverride ?? $this->ttl;

        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT',
        ];

        $payload = [
            'iss' => config('app.url', 'http://localhost:8000'),
            'sub' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'iat' => $now,
            'exp' => $now + $ttl,
        ];

        $encodedHeader = $this->base64UrlEncode(json_encode($header, JSON_THROW_ON_ERROR));
        $encodedPayload = $this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR));

        $signature = hash_hmac('sha256', "{$encodedHeader}.{$encodedPayload}", $this->secret, true);
        $encodedSignature = $this->base64UrlEncode($signature);

        return "{$encodedHeader}.{$encodedPayload}.{$encodedSignature}";
    }

    /**
     * Memverifikasi tanda tangan dan masa berlaku JWT lalu mengembalikan payload-nya.
     *
     * @return array<string, mixed>
     * @throws JwtException
     */
    public function verifyToken(string $token): array
    {
        $parts = explode('.', trim($token));

        if (count($parts) !== 3) {
            throw new JwtException('Token invalid', JwtException::CODE_INVALID);
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $parts;

        if ($encodedHeader === '' || $encodedPayload === '' || $encodedSignature === '') {
            throw new JwtException('Token invalid', JwtException::CODE_INVALID);
        }

        $headerJson = $this->base64UrlDecode($encodedHeader);
        $payloadJson = $this->base64UrlDecode($encodedPayload);
        $providedSignature = $this->base64UrlDecode($encodedSignature);

        if ($headerJson === false || $payloadJson === false || $providedSignature === false) {
            throw new JwtException('Token invalid', JwtException::CODE_INVALID);
        }

        $header = json_decode($headerJson, true);
        $payload = json_decode($payloadJson, true);

        if (!is_array($header) || !is_array($payload)) {
            throw new JwtException('Token invalid', JwtException::CODE_INVALID);
        }

        if (($header['alg'] ?? null) !== 'HS256' || ($header['typ'] ?? null) !== 'JWT') {
            throw new JwtException('Token invalid', JwtException::CODE_INVALID);
        }

        $expectedSignature = hash_hmac('sha256', "{$encodedHeader}.{$encodedPayload}", $this->secret, true);

        if (!hash_equals($expectedSignature, $providedSignature)) {
            throw new JwtException('Token invalid', JwtException::CODE_INVALID);
        }

        if (!isset($payload['exp']) || !is_numeric($payload['exp'])) {
            throw new JwtException('Token invalid', JwtException::CODE_INVALID);
        }

        if ((int) $payload['exp'] < time()) {
            throw new JwtException('Token expired', JwtException::CODE_EXPIRED);
        }

        if (!isset($payload['sub'])) {
            throw new JwtException('Token invalid', JwtException::CODE_INVALID);
        }

        return $payload;
    }

    public function getTtl(): int
    {
        return $this->ttl;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string|false
    {
        $remainder = strlen($data) % 4;
        if ($remainder !== 0) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($data, '-_', '+/'), true);
    }
}

