<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Chi tiết đồng hồ</title>
</head>
<body>
    <h2>Chi tiết đồng hồ</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <td>Mã đồng hồ</td>
            <td><?= $watch->getId() ?></td>
        </tr>
        <tr>
            <td>Tên đồng hồ</td>
            <td><?= $watch->getName() ?></td>
        </tr>
        <tr>
            <td>Thương hiệu</td>
            <td><?= $watch->getBrand() ?></td>
        </tr>
        <tr>
            <td>Loại máy</td>
            <td><?= $watch->getMovement() ?></td>
        </tr>
        <tr>
            <td>Giá</td>
            <td><?= number_format($watch->getPrice(), 0, ',', '.') ?> đ</td>
        </tr>
        <tr>
            <td>Hình ảnh</td>
            <td>
                <img src="./public/images/<?= $watch->getImage() ?>" width="200" alt="<?= $watch->getName() ?>">
            </td>
        </tr>
    </table>
    <br>
    <a href="index.php">Quay về danh sách</a>
</body>
</html>