<?php
class Auth {
    public static function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function isLoggedIn() {
        self::startSession();
        return isset($_SESSION['user_id']);
    }

    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header("Location: /gym/auth.php?action=login");
            exit();
        }
    }

    public static function requireRole($role) {
        self::requireLogin();
        if ($_SESSION['role'] !== $role) {
            header("Location: /gym/index.php");
            exit();
        }
    }

    public static function loginUser($id, $name, $email, $role) {
        self::startSession();
        $_SESSION['user_id'] = $id;
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $role;
    }

    public static function logout() {
        self::startSession();
        session_unset();
        session_destroy();
        header("Location: /gym/auth.php?action=login");
        exit();
    }
}
?>
