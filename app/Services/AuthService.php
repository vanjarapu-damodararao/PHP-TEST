<?php

namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Hash;

/**
 * JWT authentication and password verification.
 * Supports bcrypt hashes. Sample DB uses placeholder hashes; run seeder to set test passwords.
 */
class AuthService
{
    /**
     * Attempt login: validate credentials and return user + token or null.
     */
    public function attemptLogin(string $username, string $password): ?array
    {
        $user = User::where('user_login', $username)->first();
        if (!$user || !$this->verifyPassword($password, $user->user_pass)) {
            return null;
        }
        $token = $user->generateJWT();
        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * Verify password against stored hash.
     * Supports bcrypt ($2y$). Sample DB has $P$ (WordPress phpass) placeholders – use seeder for test bcrypt.
     */
    public function verifyPassword(string $password, string $hash): bool
    {
        // Bcrypt (Laravel default / modern WordPress)
        if (str_starts_with($hash, '$2')) {
            return Hash::check($password, $hash);
        }
        // WordPress $P$ (phpass) – not supported here; return false. Use bcrypt for testing.
        return false;
    }

    /**
     * Decode and validate JWT; return payload or null.
     */
    public function validateToken(string $token): ?object
    {
        try {
            $decoded = JWT::decode($token, new Key(config('app.key'), 'HS256'));
            if (empty($decoded->sub) || ($decoded->exp ?? 0) < time()) {
                return null;
            }
            return $decoded;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Get user and role from Bearer token.
     */
    public function userFromToken(?string $token): ?array
    {
        if (!$token) {
            return null;
        }
        $payload = $this->validateToken($token);
        if (!$payload) {
            return null;
        }
        $user = User::find($payload->sub);
        if (!$user) {
            return null;
        }
        return [
            'user' => $user,
            'role' => $payload->role ?? $user->primary_role,
        ];
    }
}
