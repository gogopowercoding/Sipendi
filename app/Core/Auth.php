<?php
declare(strict_types=1);

final class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        $u = Database::one(
            'SELECT u.*, r.kode AS role FROM users u JOIN roles r ON r.id = u.role_id WHERE u.email = ? AND u.aktif = 1',
            [$email]
        );
        if (!$u || !password_verify($password, $u['password_hash'])) return false;

        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int) $u['id'], 'nama' => $u['nama'], 'email' => $u['email'], 'role' => $u['role']];
        Database::run('UPDATE users SET last_login_at = NOW() WHERE id = ?', [$u['id']]);
        return true;
    }

    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function id(): int { return (int) ($_SESSION['user']['id'] ?? 0); }
    public static function role(): ?string { return $_SESSION['user']['role'] ?? null; }

    /** Wajib login; opsional batasi role. */
    public static function require(string ...$roles): void
    {
        if (!self::user()) redirect('login');
        if ($roles && !in_array(self::role(), $roles, true)) {
            http_response_code(403);
            exit('Akses ditolak untuk role Anda.');
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function hakimId(): ?int
    {
        $h = Database::one('SELECT id FROM hakim WHERE user_id = ?', [self::id()]);
        return $h ? (int) $h['id'] : null;
    }
}
