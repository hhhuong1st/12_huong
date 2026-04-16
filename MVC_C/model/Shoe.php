<?php
class Shoe {
    private string $id;
    private string $name;
    private int $price;
    private string $color;
    private int $size;
    private string $brand;
    private string $image;

    public function __construct(
        string $id,
        string $name,
        int $price,
        string $color,
        int $size,
        string $brand,
        string $image
    ){
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->color = $color;
        $this->size = $size;
        $this->brand = $brand;
        $this->image = $image;
    }

    public function getId(): string {
        return $this->id;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getPrice(): int {
        return $this->price;
    }

    public function getColor(): string {
        return $this->color;
    }

    public function getSize(): int {
        return $this->size;
    }

    public function getBrand(): string {
        return $this->brand;
    }

    public function getImage(): string {
        return $this->image;
    }
}
