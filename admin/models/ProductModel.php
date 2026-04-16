<?php
class ProductModel {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    // Lấy danh sách sản phẩm
    public function getAllProducts(): array {
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Lấy sản phẩm theo ID
    public function getProductById(int $id): array|false {
        $sql = "SELECT * FROM products WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Cập nhật sản phẩm
    public function updateProduct(int $id, string $name, float $price): bool {
        $sql = "UPDATE products SET name = :name, price = :price WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':price' => $price
        ]);
    }

    // Thêm mới sản phẩm
    public function createProduct(string $name, float $price): bool {
        $sql = "INSERT INTO products(name, price) VALUES(:name, :price)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':name' => $name,
            ':price' => $price
        ]);
    }

    // Xóa sản phẩm
    public function deleteProduct(int $id): bool {
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function countProducts(): int {
        $sql = "SELECT COUNT(*) AS total FROM products";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($row['total'] ?? 0);
    }
}
