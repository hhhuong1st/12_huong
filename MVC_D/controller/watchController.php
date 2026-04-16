<?php
require_once("model/watchModel.php");

class WatchController {
    // Thuộc tính
    private WatchModel $model;

    // Phương thức khởi tạo
    public function __construct() {
        $this->model = new WatchModel();
    }

    public function invoke(): void {
        // Điều hướng đơn giản theo tham số id
        if (!isset($_GET['id']) || trim($_GET['id']) === '') {
            $watches = $this->model->getWatchList();
            require_once './view/watch_list.php';
            return;
        }

        $id = trim($_GET['id']);
        $watch = $this->model->getWatch($id);

        if ($watch === null) {
            // Không tìm thấy -> quay về danh sách kèm thông báo
            $watches = $this->model->getWatchList();
            $error = "Không tìm thấy đồng hồ có mã: " . $id;
            require_once "./view/watch_list.php";
            return;
        }
        
        require_once "./view/watch_detail.php";
    }
}
?>