<?php
class DashboardController {
    public function index(): void {
        require_once __DIR__ . '/../config/database.php';
        require_once __DIR__ . '/../models/UserModel.php';
        require_once __DIR__ . '/../models/ProductModel.php';

        $database = new Database();
        $db = $database->connect();

        $userModel = new UserModel($db);
        $productModel = new ProductModel($db);

        $totalUsers = $userModel->countUsers();
        $totalProducts = $productModel->countProducts();
        $totalRevenue = 10000000; // demo
        $totalOrders = 50;        // demo

        require_once __DIR__ . '/../views/dashboard.php';
    }
}
