<?php 
class Router {
    public function run(): void {
        $controller = $_GET['controller'] ?? 'shoe';
        $action = $_GET['action'] ?? 'index';
        $id = $_GET['id'] ?? null;

        $controllerName = ucfirst(strtolower($controller)) . 'Controller';
        $controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(404);
            die("Controller không tồn tại: " . htmlspecialchars($controllerName, ENT_QUOTES, 'UTF-8'));
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            http_response_code(500);
            die("Class controller không tồn tại: " . htmlspecialchars($controllerName, ENT_QUOTES, 'UTF-8'));
        }

        $obj = new $controllerName();

        if (!method_exists($obj, $action)) {
            http_response_code(404);
            die("Action không tồn tại: " . htmlspecialchars($action, ENT_QUOTES, 'UTF-8'));
        }

        if ($id !== null && $id !== '') {
            $obj->$action($id);
        } else {
            $obj->$action();
        }
    }
}
?>