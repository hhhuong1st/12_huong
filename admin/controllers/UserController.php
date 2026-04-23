<?php
class UserController {
    private function isAdmin(): bool {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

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
        if (!$this->isAdmin()) {
            header('Location: index.php?page=users');
            exit;
        }
        require_once __DIR__ . '/../views/users_add.php';
    }

    public function store(): void {
        if (!$this->isAdmin()) {
            header('Location: index.php?page=users');
            exit;
        }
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

        // Upload avatar
        $avatar = null;
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $avatarName = time() . '_' . basename($_FILES['avatar']['name']);
            $uploadDir = __DIR__ . '/../assets/uploads/users/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $avatarName)) {
                $avatar = $avatarName;
            }
        }

        // Hashing the password so it's secure in the database
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        if ($userModel->createUser($name, $email, $username, $hashedPassword, $role, $avatar)) {
            header('Location: index.php?page=users');
            exit;
        }

        echo "Có lỗi xảy ra khi thêm người dùng.";
    }

    public function edit(): void {
        if (!$this->isAdmin()) {
            header('Location: index.php?page=users');
            exit;
        }
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/UserModel.php';

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            echo "ID người dùng không hợp lệ.";
            return;
        }

        $database = new Database();
        $db = $database->connect();
        
        $userModel = new UserModel($db);
        $user = $userModel->getUserById($id);

        if (!$user) {
            echo "Không tìm thấy người dùng.";
            return;
        }

        require_once __DIR__ . '/../views/users_edit.php';
    }

    public function update(): void {
        if (!$this->isAdmin()) {
            header('Location: index.php?page=users');
            exit;
        }
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/UserModel.php';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=users');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = trim($_POST['role'] ?? 'user');
        
        if ($id <= 0 || $name === '' || $email === '') {
            echo "Dữ liệu cập nhật không hợp lệ.";
            return;
        }

        $database = new Database();
        $db = $database->connect();
        
        $userModel = new UserModel($db);
        
        // Upload avatar
        $avatar = null;
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $avatarName = time() . '_' . basename($_FILES['avatar']['name']);
            $uploadDir = __DIR__ . '/../assets/uploads/users/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $avatarName)) {
                // Should potentially delete old avatar, but we'll keep it simple
                $avatar = $avatarName;
            }
        }
        
        if ($userModel->updateUser($id, $name, $email, $role, $avatar)) {
            header('Location: index.php?page=users');
            exit;
        }

        echo "Có lỗi xảy ra khi cập nhật người dùng.";
    }

    public function delete(): void {
        if (!$this->isAdmin()) {
            header('Location: index.php?page=users');
            exit;
        }
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/UserModel.php';

        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            echo "ID người dùng không hợp lệ.";
            return;
        }

        $database = new Database();
        $db = $database->connect();
        
        $userModel = new UserModel($db);

        if ($userModel->deleteUser($id)) {
            header('Location: index.php?page=users');
            exit;
        }

        echo "Có lỗi xảy ra khi xóa người dùng.";
    }
}
