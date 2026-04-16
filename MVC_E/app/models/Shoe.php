<?php 
class Shoe {
    private string $id;
    private string $name;
    private int $price;
    private int $size;
    private string $color;
    private string $image;

    public function __construct($id, $name, $price, $size, $color, $image) {
        $this -> id = $id;
        $this -> name = $name;
        $this -> price = (int)$price;
        $this -> size = (int)$size;
        $this -> color = $color;
        $this -> image = $image;
    }

    public function getId(): string { return $this -> id; }
    public function getName(): string { return $this -> name; }
    public function getPrice(): string { return $this -> price; }
    public function getSize(): string { return $this -> size; }
    public function getColor(): string { return $this -> color; }
    public function getImage(): string { return $this -> image; }
}
?>