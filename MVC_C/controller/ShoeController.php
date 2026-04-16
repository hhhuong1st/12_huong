<?php
require_once "model/ShoeModel.php";

class ShoeController {
    // thuộc tính
    private $modelShoe;

    // phương thức
    public function __construct(){
        $this->modelShoe = new ShoeModel();
    }

    public function invoke(): void
    {
        // điều hướng đơn giản theo tham số id
        if (!isset($_GET['id']) || trim($_GET['id']) === '') {
            $shoes = $this->modelShoe->getShoeList();
            require_once "./view/shoe_list.php";
            return;
        }

        $sid = trim($_GET['id']);
        $shoe = $this->modelShoe->getShoe($sid);

        if ($shoe === null) {
            // không tìm thấy → quay về danh sách kèm thông báo
            $shoes = $this->modelShoe->getShoeList();
            $error = "Không tìm thấy giày có mã: " . $sid;
            require_once "./view/shoe_list.php";
            return;
        }

        require_once "./view/shoe_detail.php";
    }
}
