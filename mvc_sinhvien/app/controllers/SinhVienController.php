<?php
require_once __DIR__ . '/../models/SinhVienModel.php';

class SinhvienController {
    private SinhVienModel $model;

    public function __construct() {
        $this->model = new SinhVienModel();
    }

    public function index(): void {
        $sinhviens = $this->model->getAll();
        require __DIR__ . '/../views/sinhvien/sinhvien.php';
    }

    public function detail($id = null): void {
        $id = (int)$id;
        $sinhvien = $this->model->getById($id);
        require __DIR__ . '/../views/sinhvien/detail.php';
    }

    public function create(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'HoTen' => trim($_POST['HoTen'] ?? ''),
                'NgaySinh' => $_POST['NgaySinh'] ?? '',
                'GioiTinh' => trim($_POST['GioiTinh'] ?? ''),
                'NoiSinh' => trim($_POST['NoiSinh'] ?? ''),
            ];
            $this->model->insert($data);
            header("Location: index.php?controller=sinhvien&action=index");
            exit;
        }
        require __DIR__ . '/../views/sinhvien/create.php';
    }

    public function edit($id = null): void {
        $id = (int)$id;
        $sinhvien = $this->model->getById($id);
        if (!$sinhvien) { die("Không tìm thấy sinh viên!"); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'HoTen' => trim($_POST['HoTen'] ?? ''),
                'NgaySinh' => $_POST['NgaySinh'] ?? '',
                'GioiTinh' => trim($_POST['GioiTinh'] ?? ''),
                'NoiSinh' => trim($_POST['NoiSinh'] ?? ''),
            ];
            $this->model->update($id, $data);
            header("Location: index.php?controller=sinhvien&action=index");
            exit;
        }
        require __DIR__ . '/../views/sinhvien/edit.php';
    }

    public function delete($id = null): void {
        $id = (int)$id;
        $this->model->delete($id);
        header("Location: index.php?controller=sinhvien&action=index");
        exit;
    }
}