<?php
class UserController {
    public function index(): void {
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/UserModel.php';

        $database = new Database();
        $db = $database->connect();

        $userModel = new UserModel($db);
        $users = $userModel->getAllUsers();

        require_once __DIR__ . '/../views/users.php';
    }

    public function create(): void {
        require_once __DIR__ . '/../views/users_add.php';
    }

    public function store(): void {
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/UserModel.php';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=users&action=create');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role = trim($_POST['role'] ?? 'user');

        if ($name === '' || $email === '' || $username === '' || $password === '') {
            echo "Vui lòng nhập đầy đủ thông tin.";
            return;
        }

        $database = new Database();
        $db = $database->connect();

        $userModel = new UserModel($db);

        // Hashing the password so it's secure in the database
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        if ($userModel->createUser($name, $email, $username, $hashedPassword, $role)) {
            header('Location: index.php?page=users');
            exit;
        }

        echo "Có lỗi xảy ra khi thêm người dùng.";
    }
}
