<?php
class Router {
    public function run(): void {
        // Lấy tham số từ URL
        $controller = $_GET['controller'] ?? 'category';
        $action = $_GET['action'] ?? 'index';
        $id = $_GET['id'] ?? null;

        // Chuẩn hóa controller
        $controller = strtolower(trim($controller));
        $action = trim($action);

        // Xác định file và class controller
        switch ($controller) {
            case 'category':
            case 'categories':
                $controllerFile = __DIR__ . '/../app/controllers/CategoryController.php';
                $controllerName = 'CategoryController';
                break;

            case 'user':
            case 'users':
                $controllerFile = __DIR__ . '/../app/controllers/UserController.php';
                $controllerName = 'UserController';
                break;

            case 'shoe':
            case 'shoes':
            default:
                $controllerFile = __DIR__ . '/../app/controllers/ShoeController.php';
                $controllerName = 'ShoeController';
                break;
        }

        // Kiểm tra file controller
        if (!file_exists($controllerFile)) {
            http_response_code(404);
            die("Controller file không tồn tại: " . htmlspecialchars($controllerFile, ENT_QUOTES, 'UTF-8'));
        }

        require_once $controllerFile;

        // Kiểm tra class controller
        if (!class_exists($controllerName)) {
            http_response_code(500);
            die("Class controller không tồn tại: " . htmlspecialchars($controllerName, ENT_QUOTES, 'UTF-8'));
        }

        $controllerObject = new $controllerName();

        // Kiểm tra method/action
        if (!method_exists($controllerObject, $action)) {
            http_response_code(404);
            die("Action không tồn tại: " . htmlspecialchars($action, ENT_QUOTES, 'UTF-8'));
        }

        // Nếu có id thì truyền vào action
        if ($id !== null && $id !== '') {
            $controllerObject->$action($id);
        } else {
            $controllerObject->$action();
        }
    }
}