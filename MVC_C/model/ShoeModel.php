<?php
require_once "Shoe.php";

class ShoeModel {

    /*
     * Trả về danh sách giày (mô phỏng dữ liệu, không dùng CSDL)
     * @return array<string, Shoe>
     */
    public function getShoeList(): array {
        return [
            "G01" => new Shoe("G01", "Giày Sneaker Năng Basic", 450000, "Trắng", 41, "Sneaker", "g01.jpg"),
            "G02" => new Shoe("G02", "Giày Running Air Zoom", 890000, "Đen", 42, "Nike", "g02.jpg"),
            "G03" => new Shoe("G03", "Giày Loafer Da", 650000, "Nâu", 40, "Classic", "g03.jpg"),
            "G04" => new Shoe("G04", "Giày Sandal Nam", 320000, "Xám", 41, "Daily", "g04.jpg"),
        ];
    }

    /*
     * Lấy chi tiết 1 đôi giày theo id
     */
    public function getShoe(string $id): ?Shoe {
        $allShoe = $this->getShoeList();
        return $allShoe[$id] ?? null;
    }
}
