<?php
require_once __DIR__ . '/../models/CategoryModel.php';

class CategoryController {
    private CategoryModel $model;

    public function __construct() {
        $this->model = new CategoryModel();
    }

    public function index(): void {
        $categories = $this->model->getAll();
        require __DIR__ . '/../../views/category/category.php';
    }

    public function detail($id = null): void {
        $id = (int)$id;
        $category = $this->model->getById($id);
        require __DIR__ . '/../../views/category/detail.php';
    }

    //thêm
    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
            ];
            $this->model->insert($data);
            header("Location: index.php?controller=category&action=index");
        }
        require __DIR__ . '/../../views/category/create.php';
    }

    //cập nhật
    public function edit($id = null): void {
        $id = (int)$id;
        $category = $this->model->getById($id);
        if (!$category) { die("Không tìm thấy loại giày!"); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
            ];
            $this->model->update($id, $data);
            header("Location: index.php?controller=category&action=index");
            exit;
        }

        require __DIR__ . '/../../views/category/edit.php';
    }

    //xóa
    public function delete($id = null): void {
        $id = (int)$id;
        $this->model->delete($id);
        header("Location: index.php?controller=category&action=index");
        exit;
    }
}
