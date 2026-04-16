<?php
require_once __DIR__ . '/../../core/Database.php';

class UserModel {
    private PDO $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    // SELECT nhiều dòng
    public function getAll(): array {
        $sql = "SELECT id, username, fullname, email 
                FROM users ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // SELECT 1 dòng theo ID
    public function getById(int $id): ?array {
        $sql = "SELECT id, username, password, fullname, email FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function insert(array $data): bool {
    $sql = "INSERT INTO users(username, password, fullname, email)
            VALUES(:username, :password, :fullname, :email)";

    $stmt = $this->conn->prepare($sql);

    return $stmt->execute([
        ':username' => $data['username'],
        ':password' => $data['password'],
        ':fullname' => $data['fullname'],
        ':email'    => $data['email']
    ]);
    }

    public function update(int $id, array $data): bool {
    $sql = "UPDATE users
    SET username=:username, fullname=:fullname, email=:email
    WHERE id=:id";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([
    ':username' => $data['username'],
    ':fullname' => $data['fullname'],
    ':email' => $data['email'],
    ':id' => $id
    ]);
    }

    public function delete(int $id): bool {
    $sql = "DELETE FROM users WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    return $stmt->execute([':id' => $id]);
}
}