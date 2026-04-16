<?php
require_once __DIR__ . '/../../core/database.php';

class SinhVienModel {
    private PDO $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAll(): array {
        $sql = "SELECT * FROM tbsinhvien ORDER BY MaSo DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id) {
        $sql = "SELECT * FROM tbsinhvien WHERE MaSo = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }

    public function insert(array $data): bool {
        $sql = "INSERT INTO tbsinhvien (HoTen, NgaySinh, GioiTinh, NoiSinh) VALUES (:hoten, :ngaysinh, :gioitinh, :noisinh)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':hoten' => $data['HoTen'],
            ':ngaysinh' => $data['NgaySinh'],
            ':gioitinh' => $data['GioiTinh'],
            ':noisinh' => $data['NoiSinh'],
        ]);
    }

    public function update(int $id, array $data): bool {
        $sql = "UPDATE tbsinhvien SET HoTen=:hoten, NgaySinh=:ngaysinh, GioiTinh=:gioitinh, NoiSinh=:noisinh WHERE MaSo=:id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':hoten' => $data['HoTen'],
            ':ngaysinh' => $data['NgaySinh'],
            ':gioitinh' => $data['GioiTinh'],
            ':noisinh' => $data['NoiSinh'],
            ':id' => $id
        ]);
    }

    public function delete(int $id): bool {
        $sql = "DELETE FROM tbsinhvien WHERE MaSo = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}