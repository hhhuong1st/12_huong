<?php 
require_once __DIR__ . '/Shoe.php';
class ShoeModel {
    /** @return Shoe[] */
    public function getAll(): array{
        return[
            new Shoe("G01", "Giày Sneaker Trắng Basic", 450000, 41, "Trắng", "g01.jpg"),
            new Shoe("G02", "Giày Running Ải Zoom", 890000, 42, "Đen", "g02.jpg"),
            new Shoe("G03", "Giày Loafer Da", 650000, 40, "Nâu", "g03.jpg"),
            new Shoe("G04", "Giày Sandal Nam", 320000, 41, "Xám", "g04.jpg"),
        ];
    }
    public function getById(string $id): ?Shoe {
        foreach ($this -> getAll() as $shoe){
            if ($shoe -> getId() === $id) return $shoe;
        }
        return null;
    }
    
}
?>