<?php

require_once __DIR__ . '/../models/UserModel.php';

class UserController
{
    private UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function index(): void
    {
        $users = $this->model->getAll();
        require __DIR__ . '/../../views/user/user.php';
    }

    public function detail(?int $id = null): void
    {
        $user = null;

        if ($id !== null) {
            $user = $this->model->getById($id);
        }

        require __DIR__ . '/../../views/user/detail.php';
    }

    // thêm
    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'username' => trim($_POST['username'] ?? ''),
                'password' => trim($_POST['password'] ?? ''),
                'fullname' => trim($_POST['fullname'] ?? ''),
                'email'    => trim($_POST['email'] ?? '')
            ];

            $this->model->insert($data);

            header("Location: index.php?controller=user&action=index");
            exit;
        }

        require __DIR__ . '/../../views/user/create.php';
    }

    //cập nhật
    public function edit($id = null): void {
        $id = (int)$id;
        $user = $this->model->getById($id);
        if (!$user) { die("Không tìm thấy người dùng!"); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
        'username' => trim($_POST['username'] ?? ""),
        'password' => trim($_POST['password'] ?? ""),
        'fullname' => trim($_POST['fullname'] ?? ""),
        'email' => trim($_POST['email'] ?? ""),
        ];
        $this->model->update($id, $data);
        header("Location: index.php?controller=user&action=index");
        exit;
        }

        require __DIR__ . '/../../views/user/edit.php';
    }

    //xóa
    public function delete($id = null): void {
        $id = (int)$id;
        $this->model->delete($id);
        header("Location: index.php?controller=user&action=index");
        exit;
    }
}