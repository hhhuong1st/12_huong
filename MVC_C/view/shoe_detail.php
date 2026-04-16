<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Chi tiết giày</title>
</head>
<body>

<h2>Chi tiết giày</h2>

<table border="1">
    <tr>
        <td>Mã giày</td>
        <td><?= $shoe->getId() ?></td>
    </tr>
    <tr>
        <td>Tên giày</td>
        <td><?= $shoe->getName() ?></td>
    </tr>
    <tr>
        <td>Thương hiệu</td>
        <td><?= $shoe->getBrand() ?></td>
    </tr>
    <tr>
        <td>Màu sắc</td>
        <td><?= $shoe->getColor() ?></td>
    </tr>
    <tr>
        <td>Size</td>
        <td><?= (int)$shoe->getSize() ?></td>
    </tr>
    <tr>
        <td>Giá</td>
        <td><?= number_format($shoe->getPrice(), 0, ',', '.') ?> đ</td>
    </tr>
    <tr>
        <td>Hình ảnh</td>
        <td>
            <img src="./public/images/<?= $shoe->getImage() ?>"
                 width="200"
                 alt="<?= $shoe->getName() ?>">
        </td>
    </tr>
</table>

<a href="index.php">← Quay về danh sách</a>

</body>
</html>
