<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class FirebaseAccountDeleter
{
    public function delete(string $uid): void
    {
        $project = config('services.firebase.project_id');
        $path = config('services.firebase.credentials_path');

        if (! is_string($project) || ! preg_match('/^[a-z0-9-]+$/', $project) ||
            ! is_string($path) || ! is_readable($path)) {
            throw new RuntimeException('Firebase account deletion is unavailable.');
        }

        try {
            $credentials = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
            if (($credentials['type'] ?? null) !== 'service_account' ||
                empty($credentials['client_email']) || empty($credentials['private_key'])) {
                throw new RuntimeException('Invalid service account.');
            }

            $now = time();
            $header = $this->base64Url(json_encode(['alg' => 'RS256', 'typ' => 'JWT'], JSON_THROW_ON_ERROR));
            $claims = $this->base64Url(json_encode([
                'iss' => $credentials['client_email'],
                'scope' => 'https://www.googleapis.com/auth/identitytoolkit',
                'aud' => 'https://oauth2.googleapis.com/token',
                'iat' => $now,
                'exp' => $now + 3600,
            ], JSON_THROW_ON_ERROR));
            $unsigned = $header.'.'.$claims;
            if (! openssl_sign($unsigned, $signature, $credentials['private_key'], OPENSSL_ALGO_SHA256)) {
                throw new RuntimeException('Unable to sign the assertion.');
            }

            $accessToken = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $unsigned.'.'.$this->base64Url($signature),
            ])->throw()->json('access_token');

            if (! is_string($accessToken) || $accessToken === '') {
                throw new RuntimeException('Unable to authorize account deletion.');
            }

            $response = Http::withToken($accessToken)->timeout(15)->post(
                'https://identitytoolkit.googleapis.com/v1/projects/'.$project.'/accounts:delete',
                ['localId' => $uid],
            );
            if (! $response->successful() && $response->json('error.message') !== 'USER_NOT_FOUND') {
                throw new RuntimeException('Unable to delete the Firebase account.');
            }

            // Previously issued Firebase ID tokens can remain valid for an hour.
            if (! Cache::put($this->uidKey($uid), true, 3900)) {
                throw new RuntimeException('Unable to revoke existing sessions.');
            }
        } catch (Throwable) {
            throw new RuntimeException('Firebase account deletion is unavailable.');
        }
    }

    public function wasDeleted(string $uid): bool
    {
        return Cache::has($this->uidKey($uid));
    }

    private function uidKey(string $uid): string
    {
        return 'deleted-firebase-uid:'.hash('sha256', $uid);
    }

    private function base64Url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
