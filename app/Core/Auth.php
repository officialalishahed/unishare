<?php
declare(strict_types=1);

final class Auth {
    public static function startSession(): void {
        if (session_status() === PHP_SESSION_ACTIVE) return;
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    public static function loginUser(array $user, bool $remember = false): void {
        self::startSession();
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];

        if ($remember) {
            $selector  = bin2hex(random_bytes(12));
            $validator = bin2hex(random_bytes(24));
            $hash      = hash('sha256', $validator);

            Database::conn()
                ->prepare('UPDATE users SET remember_selector = ?, remember_hash = ? WHERE id = ?')
                ->execute([$selector, $hash, (int)$user['id']]);

            setcookie('unishare_remember', $selector . ':' . $validator, [
                'expires'  => time() + 60 * 60 * 24 * 14,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
    }

    public static function userId(): ?int {
        self::startSession();
        if (!empty($_SESSION['user_id'])) return (int)$_SESSION['user_id'];

        $cookie = $_COOKIE['unishare_remember'] ?? '';
        if (!str_contains($cookie, ':')) return null;
        [$selector, $validator] = explode(':', $cookie, 2);

        $stmt = Database::conn()->prepare('SELECT id, remember_hash FROM users WHERE remember_selector = ? LIMIT 1');
        $stmt->execute([$selector]);
        $row = $stmt->fetch();
        if (!$row || empty($row['remember_hash'])) return null;

        if (hash_equals($row['remember_hash'], hash('sha256', $validator))) {
            $_SESSION['user_id'] = (int)$row['id'];
            return (int)$row['id'];
        }
        return null;
    }

    public static function logout(): void {
        self::startSession();
        if (!empty($_SESSION['user_id'])) {
            Database::conn()
                ->prepare('UPDATE users SET remember_selector = NULL, remember_hash = NULL WHERE id = ?')
                ->execute([(int)$_SESSION['user_id']]);
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        setcookie('unishare_remember', '', time() - 42000, '/', '', false, true);
        session_destroy();
    }
}
