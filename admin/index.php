<?php
session_start();

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/ProductController.php';

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

$publicRoutes = [
    'auth' => ['showLogin', 'login']
];

if (!isset($publicRoutes[$page]) || !in_array($action, $publicRoutes[$page], true)) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?page=auth&action=showLogin');
        exit;
    }

    // Role-based access control (RBAC) - Chỉ admin mới được quản lý người dùng
    if ($page === 'users' && isset($_SESSION['role']) && $_SESSION['role'] !== 'admin') {
        echo "<h2 style='text-align:center;color:red;margin-top:50px;'>Bạn không có quyền truy cập trang Quản lý Người Dùng!</h2>";
        exit;
    }
}

switch ($page) {
    case 'auth':
        $controller = new AuthController();
        break;
    case 'dashboard':
        $controller = new DashboardController();
        break;
    case 'users':
        $controller = new UserController();
        break;
    case 'products':
        $controller = new ProductController();
        break;
    default:
        die('Trang không tồn tại!');
}

if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    die('Action không tồn tại!');
}
