<?php
require_once __DIR__ . '/config/database.php';
try {
    $db = new Database();
    $conn = $db->connect();
    $stmt = $conn->query("SELECT * FROM users");
    $users = $stmt->fetchAll();
    echo "Users found: " . count($users) . "\n";
    print_r($users);
} catch (Exception $e) {
    echo "DB Error: " . $e->getMessage();
}
