<?php
require_once __DIR__ . '/Database.php';

class Auth {
    public static function init() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login($email, $password) {
        $user = Database::fetchOne(
            "SELECT * FROM users WHERE email = ?",
            [$email],
            's'
        );

        if ($user && password_verify($password, $user['password'])) {
            self::init();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['staff_id'] = $user['staff_id'];
            return true;
        }
        return false;
    }

    public static function logout() {
        self::init();
        session_destroy();
    }

    public static function isLoggedIn() {
        self::init();
        return isset($_SESSION['user_id']);
    }

    public static function requireRole($role) {
        self::init();
        if (!self::isLoggedIn() || $_SESSION['role'] !== $role) {
            header('Location: ../index_hospital.php');
            exit;
        }
    }

    public static function getUser() {
        self::init();
        return [
            'id' => $_SESSION['user_id'] ?? null,
            'role' => $_SESSION['role'] ?? null,
            'name' => $_SESSION['name'] ?? null,
            'staff_id' => $_SESSION['staff_id'] ?? null
        ];
    }
}
