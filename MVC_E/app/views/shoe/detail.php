<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết sản phẩm</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        .wrap {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: flex; 
            gap: 40px;
            align-items: center;
        }

    
        .photo {
            width: 350px; 
            height: auto;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

    
        table {
            flex: 1;
            border-collapse: collapse;
        }

        table tr {
            border-bottom: 1px solid #eee;
        }

        table tr:last-child {
            border-bottom: none;
        }

        table td {
            padding: 15px 10px;
        }

        table td:first-child {
            font-weight: bold;
            color: #7f8c8d;
            width: 120px;
        }

    
        tr:last-child td:last-child {
            color: #e74c3c;
            font-size: 1.5rem;
            font-weight: bold;
        }


        .back-link {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link:hover {
            color: #2980b9;
            text-decoration: underline;
        }

        .msg {
            background-color: #fce4e4;
            color: #cc0033;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #f9cccc;
        }

    </style>
</head>
<body>

    <h2>Chi tiết giày</h2>

    <?php if (!empty($error)): ?>
        <div class="msg"><?= $error ?> </div>
    <?php endif; ?>

    <?php if ($shoe): ?>
        <div class="wrap">
            <img class="photo"
                src="images/<?= htmlspecialchars($shoe->getImage(), ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($shoe->getName(), ENT_QUOTES, 'UTF-8') ?>">

            <table>
                <tr><td>Mã giày</td><td><strong>#<?= htmlspecialchars($shoe->getId(), ENT_QUOTES, 'UTF-8') ?></strong></td></tr>
                <tr><td>Tên giày</td><td><?= htmlspecialchars($shoe->getName(), ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><td>Màu sắc</td><td><?= htmlspecialchars($shoe->getColor(), ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><td>Size</td><td><?= (int)$shoe->getSize() ?></td></tr>
                <tr><td>Giá</td><td><?= number_format($shoe->getPrice(), 0, ',', '.') ?> đ</td></tr>
            </table>
        </div>
    <?php else: ?>
        <p style="text-align:center;">Không có dữ liệu để hiển thị.</p>
    <?php endif; ?>

    <a href="index.php?controller=shoe&action=index" class="back-link">← Quay lại danh sách</a>

</body>
</html>