<?php
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../models/Users.php';
require_once __DIR__ . '/../models/Songs.php';

class Usercontroller
{
    public static function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login(string $username, string $password): bool
    {
        $user = User::findByUsername($username);
        if (!$user) {
            return false;
        }

        if (password_verify($password, $user['password']) || $password === $user['password']) {
            self::startSession();
            $_SESSION['username'] = $user['username'];
            return true;
        }

        return false;
    }

    public static function logout(): void
    {
        self::startSession();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            setcookie(session_name(), '', time() - 42000, '/');
        }

        session_destroy();
    }

    public static function requireLogin(): void
    {
        self::startSession();

        if (empty($_SESSION['username'])) {
            header('Location: login.php');
            exit();
        }
    }

    public static function getCurrentUser(): ?string
    {
        self::startSession();
        return $_SESSION['username'] ?? null;
    }

    public static function listSongs(): array
    {
        return Song::all();
    }

    public static function findSong(int $id): ?array
    {
        return Song::find($id);
    }

    public static function addSong(array $data): bool
    {
        return Song::create($data);
    }

    public static function updateSong(int $id, array $data): bool
    {
        return Song::update($id, $data);
    }

    public static function deleteSong(int $id): bool
    {
        return Song::delete($id);
    }
}
