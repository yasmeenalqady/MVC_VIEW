<?php
namespace App\Controllers;

use App\Models\User;

class LoginController {
    private $userModel;

    public function __construct($db) {
        $this->userModel = new User($db);

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // صفحة تسجيل الدخول
    public function index() {
        require __DIR__ . '/../Views/login.php';
    }

    // معالجة تسجيل الدخول
    public function loginprocess() {
    // الحقل في الفورم الآن اسمه "email" (يمكن أن يكون إيميل أو username)
    $login = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    // die("وصلنا للدالة loginprocess");
    // استخدام ميثود في الموديل يقبل الإيميل أو اسم المستخدم
    $user = $this->userModel->findByEmailOrUsername($login);
    
    if ($user && password_verify($password, $user['password'])) {
       
        $_SESSION['user'] = $user;
        require __DIR__ . '/../Views/home.php';
        exit;
    } else {
        $_SESSION['error'] = "❌ البريد الإلكتروني / اسم المستخدم أو كلمة المرور غير صحيحة.";
        require __DIR__ . '/../Views/login.php';
        exit;
    }
}


    // صفحة الـ Dashboard


    // تسجيل الخروج
    public function logout() {
        session_destroy();
        header("Location: /login");
        exit;
    }
}
