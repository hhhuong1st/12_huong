<?php
class Student {
    private $id;
    private $name;
    private $birthday;
    private $gender;
    private $address;

    public function __construct($id, $name, $birthday, $gender, $address) {
        $this->id = $id;
        $this->name = $name;
        $this->birthday = $birthday;
        $this->gender = $gender;
        $this->address = $address;
    }

    public function getID() {
        return $this->id;
    }

    public function getName() {
        return $this->name;
    }

    public function getBirthday() {
        return $this->birthday;
    }

    public function getGender() {
        return $this->gender;
    }

    public function getAddress() {
        return $this->address;
    }
}
?>