<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Danh sách đồng hồ</title>
</head>
<body>
    <h2>Danh sách đồng hồ (MVC_watch)</h2>
    
    <?php if (!empty($error)): ?>
        <div class="msg"><?= $error ?></div>
    <?php endif; ?>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Mã</th>
            <th>Tên đồng hồ</th>
            <th>Hãng</th>
            <th>Loại máy</th>
            <th>Giá</th>
            <th>Hình ảnh</th>
        </tr>
        <?php foreach ($watches as $watch): ?>
        <tr>
            <td>
                <a href="index.php?id=<?= $watch->getId() ?>">
                    <?= $watch->getId() ?>
                </a>
            </td>
            <td><?= $watch->getName() ?></td>
            <td><?= $watch->getBrand() ?></td>
            <td><?= $watch->getMovement() ?></td>
            <td class="price"><?= number_format($watch->getPrice(), 0, ',', '.') ?> đ</td>
            <td>
                <img src="./public/images/<?= $watch->getImage() ?>" width="200" alt="<?= $watch->getName() ?>">
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>