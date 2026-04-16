<?php
class Watch {
    private string $id;
    private string $name;
    private int $price;
    private string $movement; // loại máy
    private string $brand;
    private string $image; // file hình ảnh

    public function __construct(string $id, string $name, string $brand, string $movement, int $price, string $image) {
        $this->id = $id;
        $this->name = $name;
        $this->brand = $brand;
        $this->movement = $movement;
        $this->price = $price;
        $this->image = $image;
    }

    public function getId(): string {
        return $this->id;
    }
    public function getName(): string {
        return $this->name;
    }
    public function getBrand(): string {
        return $this->brand;
    }
    public function getMovement(): string {
        return $this->movement;
    }
    public function getPrice(): int {
        return $this->price;
    }
    public function getImage(): string {
        return $this->image;
    }
}
?>