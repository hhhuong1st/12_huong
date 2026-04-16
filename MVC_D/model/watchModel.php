<?php
require_once "watch.php";

class WatchModel {
    /**
     * Trả về danh sách đồng hồ (mô phỏng dữ liệu, không dùng CSDL)
     * @return array<string, Watch>
     */
    public function getWatchList(): array {
        return [
            "DH01" => new Watch("DH01", "Đồng hồ Classic 40mm", "AH1", "Quartz", 750000, "dh01.jpg"),
            "DH02" => new Watch("DH02", "Đồng hồ Sport Chrono", "Z1", "Automatic", 1850000, "dh02.jpg"),
            "DH03" => new Watch("DH03", "Đồng hồ Minimal 38mm", "Simple", "Quartz", 990000, "dh03.jpg"),
            "DH04" => new Watch("DH04", "Đồng hồ Diver 200m", "Ocean", "Automatic", 2650000, "dh04.jpg")
        ];
    }

    /**
     * Lấy chi tiết 1 đồng hồ theo id
     */
    public function getWatch(string $id): ?Watch {
        $allWatch = $this->getWatchList();
        return $allWatch[$id] ?? null;
    }
}
?>