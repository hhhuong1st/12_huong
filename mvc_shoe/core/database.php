<?php
class Database {
    private string $host = "localhost";
    private string $dbname = "dbshoe";
    private string $username = "root";
    private string $password = "";

    public function connect(): PDO {
        try {
            // Thiết lập chuỗi Data Source Name (DSN)
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            
            // Khởi tạo đối tượng PDO
            $conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
            
            return $conn;
        } catch (PDOException $e) {
            // Thông báo lỗi nếu kết nối thất bại
            die("Lỗi kết nối CSDL: " . $e->getMessage());
        }
    }
}
?>