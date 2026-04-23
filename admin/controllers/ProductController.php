<?php
class ProductController {
    public function index(): void {
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/ProductModel.php';

        $database = new Database();
        $db = $database->connect();

        $productModel = new ProductModel($db);
        $products = $productModel->getAllProducts();

        require_once __DIR__ . '/../views/products_list.php';
    }

    private function isAdmin(): bool {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    public function create(): void {
        if (!$this->isAdmin()) {
            header('Location: index.php?page=products');
            exit;
        }
        require_once __DIR__ . '/../views/products_add.php';
    }

    public function store(): void {
        if (!$this->isAdmin()) {
            header('Location: index.php?page=products');
            exit;
        }
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/ProductModel.php';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=products&action=create');
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);

        if ($name === '' || $price < 0) {
            echo "Dữ liệu không hợp lệ.";
            return;
        }

        $database = new Database();
        $db = $database->connect();

        $productModel = new ProductModel($db);

        if ($productModel->createProduct($name, $price)) {
            header('Location: index.php?page=products');
            exit;
        } else {
            echo "Có lỗi xảy ra khi thêm sản phẩm.";
        }
    }

    public function edit(): void {
        if (!$this->isAdmin()) {
            header('Location: index.php?page=products');
            exit;
        }
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/ProductModel.php';

        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            echo "ID sản phẩm không hợp lệ.";
            return;
        }

        $database = new Database();
        $db = $database->connect();

        $productModel = new ProductModel($db);
        $product = $productModel->getProductById($id);

        if (!$product) {
            echo "Không tìm thấy sản phẩm.";
            return;
        }

        require_once __DIR__ . '/../views/products_edit.php';
    }

    public function update(): void {
        if (!$this->isAdmin()) {
            header('Location: index.php?page=products');
            exit;
        }
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/ProductModel.php';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=products');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);

        if ($id <= 0 || $name === '' || $price < 0) {
            echo "Dữ liệu cập nhật không hợp lệ.";
            return;
        }

        $database = new Database();
        $db = $database->connect();

        $productModel = new ProductModel($db);

        if ($productModel->updateProduct($id, $name, $price)) {
            header('Location: index.php?page=products');
            exit;
        } else {
            echo "Có lỗi xảy ra khi cập nhật sản phẩm.";
        }
    }

    public function delete(): void {
        if (!$this->isAdmin()) {
            header('Location: index.php?page=products');
            exit;
        }
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/ProductModel.php';

        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            echo "ID sản phẩm không hợp lệ.";
            return;
        }

        $database = new Database();
        $db = $database->connect();

        $productModel = new ProductModel($db);

        if ($productModel->deleteProduct($id)) {
            header('Location: index.php?page=products');
            exit;
        } else {
            echo "Có lỗi xảy ra khi xóa sản phẩm.";
        }
    }
}
