<?php
class Router {
    public function run(): void {
        $controller = $_GET['controller'] ?? 'sinhvien';
        $action = $_GET['action'] ?? 'index';
        $id = $_GET['id'] ?? null;

        switch (strtolower($controller)) {
            case 'sinhvien':
                $controllerName = 'SinhvienController';
                $controllerFile = __DIR__ . '/../app/controllers/SinhvienController.php';
                break;
            default:
                die("Controller không tồn tại!");
        }

        if (!file_exists($controllerFile)) {
            die("File controller không tồn tại!");
        }
        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            die("Class controller không tồn tại!");
        }

        $controllerObject = new $controllerName();

        if (!method_exists($controllerObject, $action)) {
            die("Action không tồn tại!");
        }

        if ($id !== null && $id !== '') {
            $controllerObject->$action($id);
        } else {
            $controllerObject->$action();
        }
    }
}
