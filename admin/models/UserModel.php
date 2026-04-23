<?php
class UserModel {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAllUsers(): array {
        $sql = "SELECT id, name, email, avatar, username, role, created_at FROM users ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function createUser(string $name, string $email, string $username, string $password, string $role, ?string $avatar = null): bool {
        $sql = "INSERT INTO users(name, email, username, PASSWORD, role, avatar) VALUES(:name, :email, :username, :password, :role, :avatar)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':username' => $username,
            ':password' => $password,
            ':role' => $role,
            ':avatar' => $avatar
        ]);
    }

    public function getUserByUsername(string $username): array|false {
        $sql = "SELECT * FROM users WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }

    public function getUserById(int $id): array|false {
        $sql = "SELECT id, name, email, avatar, username, role FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function updateUser(int $id, string $name, string $email, string $role, ?string $avatar = null): bool {
        if ($avatar !== null) {
            $sql = "UPDATE users SET name = :name, email = :email, role = :role, avatar = :avatar WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':name' => $name,
                ':email' => $email,
                ':role' => $role,
                ':avatar' => $avatar
            ]);
        } else {
            $sql = "UPDATE users SET name = :name, email = :email, role = :role WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':name' => $name,
                ':email' => $email,
                ':role' => $role
            ]);
        }
    }

    public function deleteUser(int $id): bool {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function countUsers(): int {
        $sql = "SELECT COUNT(*) AS total FROM users";
        $stmt = $this->conn->query($sql);
        $row = $stmt->fetch();
        return (int)($row['total'] ?? 0);
    }
}
