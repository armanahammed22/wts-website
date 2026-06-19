<?php

namespace App\Core;

class Auth
{
    public static function user(): ?array
    {
        $userId = App::getInstance()->session()->get('user_id');
        if (!$userId) {
            return null;
        }
        return App::getInstance()->db()->fetch(
            'SELECT id, name, email, phone, role, avatar, email_verified_at FROM users WHERE id = ? AND status = 1',
            [$userId]
        );
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int) $user['id'] : null;
    }

    public static function isAdmin(): bool
    {
        $user = self::user();
        return $user && in_array($user['role'], ['admin', 'super_admin', 'manager']);
    }

    public static function login(array $user): void
    {
        $session = App::getInstance()->session();
        $session->set('user_id', $user['id']);
        $session->set('user_role', $user['role']);
        session_regenerate_id(true);
    }

    public static function logout(): void
    {
        $session = App::getInstance()->session();
        $session->remove('user_id');
        $session->remove('user_role');
        session_regenerate_id(true);
    }

    public static function attempt(string $email, string $password): ?array
    {
        $user = App::getInstance()->db()->fetch(
            'SELECT * FROM users WHERE email = ? AND status = 1',
            [$email]
        );
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
}
