<?php
declare(strict_types=1);

class Auth
{
    public static function usernameExists(JsonStore $store, string $username): bool
    {
        foreach ($store->all('users') as $user) {
            if (strcasecmp((string) ($user['username'] ?? ''), $username) === 0) {
                return true;
            }
        }
        return false;
    }

    public static function register(JsonStore $store, string $username, string $password): bool
    {
        $username = trim($username);
        if (strlen($username) < 3 || strlen($password) < 8 || self::usernameExists($store, $username)) {
            return false;
        }

        $users = $store->all('users');
        $store->add('users', [
            'id' => 'USR-' . str_pad((string) (count($users) + 1), 3, '0', STR_PAD_LEFT),
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'Staff'
        ]);
        return true;
    }

    public static function check(JsonStore $store, string $username, string $password): bool
    {
        foreach ($store->all('users') as $user) {
            if (
                ($user['username'] ?? '') === $username &&
                password_verify($password, (string) ($user['password'] ?? ''))
            ) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'username' => $username,
                    'role' => $user['role'] ?? 'Staff'
                ];
                return true;
            }
        }
        return false;
    }

    public static function loggedIn(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function requireLogin(): void
    {
        if (!self::loggedIn()) {
            header('Location: login.php');
            exit;
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
