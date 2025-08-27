<?php

namespace App\Controllers;
use App\Controllers\AuthController;
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
use App\Models\User;

class UserController {
    private $userModel;

    public function __construct($db) {
        $this->userModel = new User($db);
    }

  public function index() {
    AuthController::check();

    $search = $_GET['search'] ?? '';
    $perPage = 10; 
    $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $currentPage = max($currentPage, 1);
    $offset = ($currentPage - 1) * $perPage;

    if ($search) {
        $users = $this->userModel->searchPaginated($search, $perPage, $offset);
        $total = $this->userModel->countSearch($search);
    } else {
        $users = $this->userModel->allPaginated($perPage, $offset);
        $total = $this->userModel->countAll();
    }

    $totalPages = ceil($total / $perPage);

    // ✅ تمرير المتغيرات للفيو
    $perPage = $perPage;
    $currentPage = $currentPage;
    $totalPages = $totalPages;
    $search = $search;
    $users = $users;

    require __DIR__ . '/../Views/users/index.php';
}





    // عرض المستخدمين المحذوفين
public function deleted() {
     AuthController::check(); 
    $deletedUsers = $this->userModel->allDeleted(); // يجب أن تكون موجودة في الموديل
    require __DIR__ . '/../Views/users/deleted_users.php';
}


    public function show($id) {
         AuthController::check(); 
        $user = $this->userModel->find($id);
        require __DIR__ . '/../Views/users/show.php';
    }

    public function create() {
         AuthController::check(); 
        require __DIR__ . '/../Views/users/create.php';
    }

    public function store() {
        AuthController::check(); 
    $data = [
        'name' => $_POST['name'] ?? '',
        'username' => $_POST['username'] ?? '',
        'password' => isset($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : '',
        'email' => $_POST['email'] ?? '',
        'description' => $_POST['description'] ?? '',
        'status' => $_POST['status'] ?? 'active',
        'role' => $_POST['role'] ?? 'user'
    ];

    $result = $this->userModel->create($data);

    if (!$result) {
        // البريد الإلكتروني موجود مسبقًا
        $_SESSION['error'] = "❌ البريد الإلكتروني موجود مسبقًا. اختر بريدًا آخر.";
        header("Location: /MVC/public/users");
        exit;
    }

    header("Location: /MVC/public/users");
    exit;
}


    public function edit($id) {
        $user = $this->userModel->find($id);
        require __DIR__ . '/../Views/users/edit.php';
    }

    public function update($id) {
         AuthController::check(); 
        $data = [
            'name' => $_POST['name'] ?? '',
            'username' => $_POST['username'] ?? '',
             'password' => isset($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : '',
            'email' => $_POST['email'] ?? '',
            'description' => $_POST['description'] ?? '',
            'status' => $_POST['status'] ?? 'active',
            'role' => $_POST['role'] ?? 'user'
        ];

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $this->userModel->update($id, $data);
        header("Location: /MVC/public/users");
        exit;
    }

    public function destroy($id) {
         AuthController::check(); 
        $this->userModel->softDelete($id);
        header("Location: /MVC/public/users");
        exit;
    }

    public function restore($id) {
         AuthController::check(); 
        $this->userModel->restore($id);
        header("Location: /MVC/public/users/deleted");
        exit;
    }

    public function destroyPermanent($id) {
         AuthController::check(); 
        $this->userModel->destroy($id);
        header("Location: /MVC/public/users/deleted");
        exit;
    }
    
}
