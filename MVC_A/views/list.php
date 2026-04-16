<!DOCTYPE html>
<html>
<head>
    <title>Danh sách sản phẩm</title>
</head>
<body>
    <h1>Danh sách sản phẩm</h1>

    <ul>
        <?php foreach ($products as $product): ?>
            <li>
                <?= $product['name'] ?> -
                <?= number_format($product['price']) ?> VND
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
