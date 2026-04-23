<?php
require_once __DIR__ . '/../../core/Database.php';

class CategoryModel {
    private PDO $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }
    //Select nhiều dòng
    public function getAll(): array {
        $sql = "SELECT * FROM categories ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    //select 1 dòng theo id
    public function getById(int $id): ?array {
        $sql = "SELECT * FROM categories WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    //thêm mới
    public function insert(array $data): bool {
        $sql = "INSERT INTO categories(name, description) 
                VALUES(:name, :description)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':name' => $data['name'],
            ':description' => $data['description']
        ]);
    }

    //cập nhật
    public function update(int $id, array $data): bool {
        $sql = "UPDATE categories 
                SET name=:name, description=:description 
                WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':name' => $data['name'],
            ':description' => $data['description'],
            ':id' => $id
        ]);
    }

    //xóa
    public function delete(int $id): bool {
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
