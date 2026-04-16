<?php
class ProductModel {

    // Hàm lấy danh sách sản phẩm (giả lập)
    public function getAllProducts() {
        return [
            ['id' => 1, 'name' => 'Giày chạy bộ', 'price' => 500000],
            ['id' => 2, 'name' => 'Giày bóng đá', 'price' => 700000],
        ];
    }

    // Hàm lấy chi tiết sản phẩm theo ID
    public function getProductById($id) {
        $products = $this->getAllProducts();

        foreach ($products as $product) {
            if ($product['id'] == $id) {
                return $product;
            }
        }
        return null; // Không tìm thấy sản phẩm
    }
}
