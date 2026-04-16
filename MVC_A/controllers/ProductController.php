<?php
class ProductController {

    public function list() {
        // Gọi Model để lấy dữ liệu
        require_once "./models/ProductModel.php";
        $productModel = new ProductModel();
        $products = $productModel->getAllProducts();

        // Gọi View và truyền dữ liệu
        require_once "./views/list.php";
    }

    public function detail($id) {
        require_once "./models/ProductModel.php";
        $productModel = new ProductModel();
        $product = $productModel->getProductById($id);

        // Truyền dữ liệu tới View
        require_once "./views/detail.php";
    }
}
