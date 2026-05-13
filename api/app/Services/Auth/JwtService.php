<?php

namespace App\Services\Auth;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use UnexpectedValueException;

class JwtService
{
    public function issueToken(User $user, array $claims = []): array
    {
        $now = now();
        $expiresAt = $now->copy()->addMinutes($this->ttl());
        $jti = (string) Str::uuid();

        $payload = array_merge($claims, [
            'iss' => config('jwt.issuer'),
            'sub' => $user->getKey(),
            'iat' => $now->timestamp,
            'nbf' => $now->timestamp,
            'exp' => $expiresAt->timestamp,
            'jti' => $jti,
        ]);

        return [
            'token' => JWT::encode($payload, $this->secret(), config('jwt.algo')),
            'expires_in' => $now->diffInSeconds($expiresAt),
        ];
    }

    public function decodeToken(string $token): object
    {
        try {
            $payload = JWT::decode($token, new Key($this->secret(), config('jwt.algo')));
        } catch (UnexpectedValueException $exception) {
            throw new AuthenticationException('Invalid token.', previous: $exception);
        }

        $jti = $payload->jti ?? null;

        if (is_string($jti) && Cache::has($this->blacklistKey($jti))) {
            throw new AuthenticationException('Token has been invalidated.');
        }

        return $payload;
    }

    public function authenticate(string $token): User
    {
        $payload = $this->decodeToken($token);
        $userId = $payload->sub ?? null;

        $user = User::query()->find($userId);

        if (! $user) {
            throw new AuthenticationException('Authenticated user no longer exists.');
        }

        return $user;
    }

    public function invalidate(string $token): void
    {
        $payload = $this->decodeToken($token);
        $jti = $payload->jti ?? null;
        $exp = isset($payload->exp) ? Carbon::createFromTimestampUTC((int) $payload->exp) : now()->addMinutes($this->ttl());

        if (is_string($jti)) {
            Cache::put($this->blacklistKey($jti), true, $exp);
        }
    }

    public function refresh(string $token, User $user, array $claims = []): array
    {
        $this->invalidate($token);

        return $this->issueToken($user, $claims);
    }

    private function ttl(): int
    {
        return max(1, (int) config('jwt.ttl', 60));
    }

    private function secret(): string
    {
        $secret = (string) config('jwt.secret', '');
        $secret = Str::startsWith($secret, 'base64:')
            ? base64_decode(Str::after($secret, 'base64:'), true) ?: $secret
            : $secret;

        if ($secret === '') {
            throw new AuthenticationException('JWT secret is not configured.');
        }

        return $secret;
    }

    private function blacklistKey(string $jti): string
    {
        return 'jwt_blacklist:'.$jti;
    }
}
