<?php
class UserModel {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAllUsers(): array {
        $sql = "SELECT id, name, email, username, role, created_at FROM users ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function createUser(string $name, string $email, string $username, string $password, string $role): bool {
        $sql = "INSERT INTO users(name, email, username, PASSWORD, role) VALUES(:name, :email, :username, :password, :role)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':username' => $username,
            ':password' => $password,
            ':role' => $role
        ]);
    }

    public function getUserByUsername(string $username): array|false {
        $sql = "SELECT * FROM users WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }

    public function countUsers(): int {
        $sql = "SELECT COUNT(*) AS total FROM users";
        $stmt = $this->conn->query($sql);
        $row = $stmt->fetch();
        return (int)($row['total'] ?? 0);
    }
}
