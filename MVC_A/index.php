<?php
include_once "controllers/ProductController.php";

// Xử lý URL: /product/list
$productController = new ProductController();
$productController->list();

// Xử lý URL: /product/detail/1
$productController = new ProductController();
$productController->detail(1);