<?php
namespace App\Controllers;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class AuthController {
    public static function check() {
        if (!isset($_SESSION['user'])) {
            // إذا لم يكن المستخدم مسجّل دخول، إعادة التوجيه لصفحة تسجيل الدخول
            header("Location: /MVC/public/login");
            exit;
        }
    }

    public static function isAdmin() {
        self::check();
        return $_SESSION['user']['role'] === 'admin';
    }

    public static function logout() {
        session_destroy();
        header("Location: /MVC/public/login");
        exit;
    }
}
