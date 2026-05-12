<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class JwtService
{
    public function issueForUser(User $user): string
    {
        $now = time();

        return $this->encode([
            'iss' => config('app.url'),
            'sub' => (string) $user->id,
            'email' => $user->email,
            'iat' => $now,
            'exp' => $now + (60 * 60 * 24),
        ]);
    }

    private function encode(array $payload): string
    {
        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT',
        ];

        $segments = [
            $this->base64UrlEncode(json_encode($header, JSON_THROW_ON_ERROR)),
            $this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR)),
        ];

        $signature = hash_hmac('sha256', implode('.', $segments), $this->secret(), true);
        $segments[] = $this->base64UrlEncode($signature);

        return implode('.', $segments);
    }

    private function secret(): string
    {
        $key = (string) config('app.key');

        if (Str::startsWith($key, 'base64:')) {
            return base64_decode(substr($key, 7), true) ?: $key;
        }

        return $key;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
