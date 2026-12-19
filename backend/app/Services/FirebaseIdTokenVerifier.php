<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FirebaseIdTokenVerifier
{
    private const CERTIFICATE_URL = 'https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com';

    private const CACHE_KEY = 'firebase_secure_token_certificates';

    /**
     * @return array<string, mixed>|null
     */
    public function verify(string $token): ?array
    {
        $projectId = config('services.firebase.project_id');

        if (! is_string($projectId) || $projectId === '') {
            throw new RuntimeException('Firebase authentication is not configured.');
        }

        $parts = explode('.', $token);
        if (count($parts) !== 3 || strlen($token) > 16384) {
            return null;
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $parts;
        $header = $this->decodeJson($encodedHeader);
        $payload = $this->decodeJson($encodedPayload);
        $signature = $this->decodeBase64Url($encodedSignature);

        if (! is_array($header) || ! is_array($payload) || $signature === null ||
            ($header['alg'] ?? null) !== 'RS256' ||
            ! is_string($header['kid'] ?? null) || $header['kid'] === '') {
            return null;
        }

        $now = time();
        if (($payload['aud'] ?? null) !== $projectId ||
            ($payload['iss'] ?? null) !== 'https://securetoken.google.com/'.$projectId ||
            ! is_string($payload['sub'] ?? null) || $payload['sub'] === '' || strlen($payload['sub']) > 128 ||
            ! is_int($payload['exp'] ?? null) || $payload['exp'] <= $now ||
            ! is_int($payload['iat'] ?? null) || $payload['iat'] < 0 || $payload['iat'] > $now + 30 ||
            ! is_int($payload['auth_time'] ?? null) || $payload['auth_time'] < 0 || $payload['auth_time'] > $now + 30) {
            return null;
        }

        $certificates = Cache::get(self::CACHE_KEY);
        if (! is_array($certificates)) {
            $certificates = $this->fetchCertificates();
        } elseif (! isset($certificates[$header['kid']]) && Cache::add(self::CACHE_KEY.'_refresh', true, 60)) {
            $certificates = $this->fetchCertificates();
        }

        $certificate = $certificates[$header['kid']] ?? null;
        if (! is_string($certificate) ||
            openssl_verify($encodedHeader.'.'.$encodedPayload, $signature, $certificate, OPENSSL_ALGO_SHA256) !== 1) {
            return null;
        }

        if (($payload['firebase']['sign_in_provider'] ?? null) !== 'google.com' ||
            ($payload['email_verified'] ?? false) !== true ||
            ! is_string($payload['email'] ?? null) ||
            filter_var($payload['email'], FILTER_VALIDATE_EMAIL) === false ||
            strlen($payload['email']) > 255) {
            return null;
        }

        return $payload;
    }

    /**
     * @return array<string, string>
     */
    private function fetchCertificates(): array
    {
        try {
            $response = Http::connectTimeout(3)->timeout(6)->get(self::CERTIFICATE_URL);
        } catch (ConnectionException $exception) {
            throw new RuntimeException('Firebase certificates are unavailable.', previous: $exception);
        }

        $certificates = $response->json();
        if (! $response->successful() || ! is_array($certificates) || $certificates === []) {
            throw new RuntimeException('Firebase certificates are unavailable.');
        }

        if (preg_match('/(?:^|,)\s*max-age=(\d+)/i', $response->header('Cache-Control') ?? '', $matches) === 1) {
            $seconds = min((int) $matches[1], 21600);
            if ($seconds > 0) {
                Cache::put(self::CACHE_KEY, $certificates, $seconds);
            }
        }

        return $certificates;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function decodeJson(string $value): ?array
    {
        $decoded = $this->decodeBase64Url($value);
        if ($decoded === null) {
            return null;
        }

        $json = json_decode($decoded, true);

        return is_array($json) ? $json : null;
    }

    private function decodeBase64Url(string $value): ?string
    {
        if ($value === '' || preg_match('/^[A-Za-z0-9_-]+$/D', $value) !== 1) {
            return null;
        }

        $decoded = base64_decode(strtr($value, '-_', '+/'), true);

        return $decoded === false ? null : $decoded;
    }
}
