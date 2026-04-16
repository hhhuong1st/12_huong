<?php  
class Database {
    private string $host = "localhost";
    private string $dbname = "dbsinhvien";
    private string $username = "root";
    private string $password = "";

    public function connect(): PDO {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
            return $conn;
        } catch (PDOException $e) {
            die (" Lỗi kết nối CSDL: " .$e->getMessage());
        }
    }
}
?>