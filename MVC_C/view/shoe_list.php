<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Danh sách giày</title>
</head>
<body>

<h2>Danh sách giày (MVC_GIÀY)</h2>

<?php if (!empty($error)): ?>
    <div class="msg"><?= $error ?></div>
<?php endif; ?>

<table border="1">
    <tr>
        <th>Mã</th>
        <th>Tên giày</th>
        <th>Thương hiệu</th>
        <th>Màu</th>
        <th>Size</th>
        <th>Giá</th>
        <th>Hình ảnh</th>
    </tr>

    <?php foreach ($shoes as $shoe): ?>
        <tr>
            <td>
                <a href="index.php?id=<?= $shoe->getId() ?>">
                    <?= $shoe->getId() ?>
                </a>
            </td>
            <td><?= $shoe->getName() ?></td>
            <td><?= $shoe->getBrand() ?></td>
            <td><?= $shoe->getColor() ?></td>
            <td><?= (int)$shoe->getSize() ?></td>
            <td class="price">
                <?= number_format($shoe->getPrice(), 0, ',', '.') ?> đ
            </td>
            <td>
                <img src="./public/images/<?= $shoe->getImage() ?>"
                     width="80"
                     alt="<?= $shoe->getName() ?>">
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
