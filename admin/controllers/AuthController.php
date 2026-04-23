<?php
class AuthController {
    public function showLogin(): void {
        require_once __DIR__ . '/../views/login.php';
    }

    public function login(): void {
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/UserModel.php';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=auth&action=showLogin');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $database = new Database();
        $db = $database->connect();
        $userModel = new UserModel($db);

        $user = $userModel->getUserByUsername($username);

        $dbPass = $user['password'] ?? $user['PASSWORD'] ?? '';
        if ($user && (password_verify($password, $dbPass) || $password === $dbPass)) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['avatar'] = $user['avatar'];
            $_SESSION['role'] = $user['role'];

            header('Location: index.php?page=dashboard');
            exit;
        }

        $error = "Tên đăng nhập hoặc mật khẩu không đúng!";
        require_once __DIR__ . '/../views/login.php';
    }

    public function logout(): void {
        session_unset();
        session_destroy();
        header('Location: index.php?page=auth&action=showLogin');
        exit;
    }
}
