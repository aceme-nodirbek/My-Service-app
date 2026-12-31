<?php
declare(strict_types=1);

namespace App;

final class Auth
{
    private static ?array $user = null;
    private static bool $resolved = false;

    public static function user(): ?array
    {
        if (self::$resolved) {
            return self::$user;
        }
        self::$resolved = true;

        $id = $_SESSION['user_id'] ?? null;
        if (!$id) {
            return null;
        }

        $stmt = Database::pdo()->prepare('SELECT id, name, email, role, company, phone, created_at FROM users WHERE id = ?');
        $stmt->execute([(int) $id]);
        $user = $stmt->fetch();

        if (!$user) {
            unset($_SESSION['user_id']);

            return null;
        }

        self::$user = $user;

        return $user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    public static function id(): ?int
    {
        $user = self::user();

        return $user ? (int) $user['id'] : null;
    }

    public static function login(int $userId): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        unset($_SESSION['login_attempts'], $_SESSION['login_locked_until']);
        self::$resolved = false;
        self::$user = null;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
    }

    public static function requireLogin(string $intended = '/account'): array
    {
        $user = self::user();
        if (!$user) {
            $_SESSION['intended'] = $intended;
            flash('info', 'Davom etish uchun tizimga kiring yoki hisob yarating.');
            redirect('/login');
        }

        return $user;
    }

    public static function requireAdmin(): array
    {
        $user = self::user();
        if (!$user) {
            $_SESSION['intended'] = $_SERVER['REQUEST_URI'] ?? '/admin';
            flash('info', 'Admin panelga kirish uchun tizimga kiring.');
            redirect('/login');
        }
        if ($user['role'] !== 'admin') {
            abort_http(403);
        }

        return $user;
    }
}
