
<?php 
require_once __DIR__ . '/../models/ShoeModel.php';
class ShoeController {
    public function index(): void{
        $model = new ShoeModel();
        $shoes = $model -> getAll();
        require __DIR__ . '/../views/shoe/lists.php';
    }
    public function detail($id = null): void {
        $model = new ShoeModel();

        if ($id == null || trim((string)$id) == ''){
            $shoe = null;
            $error = "Thiếu mã giày!";
            require __DIR__ . '/../views/shoe/detail.php';
            return;
        }
        $shoe = $model -> getById((string)$id);
        if ($shoe === null){
            $error = "Không tìm thấy giày có mã: ".
            htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8');

        }
        require __DIR__ . '/../views/shoe/detail.php';
    }
}
?>