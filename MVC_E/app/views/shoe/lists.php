<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
        body {
            background-color: #f4f7f6;
            color: #333;
            padding: 20px;
            display: flex;
            justify-content: center;
        }

        table {
            width: 90%;
            max-width: 1000px;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden; 
        }

     
        th {
            background-color: #2c3e50;
            color: #ffffff;
            font-weight: 600;
            text-transform: uppercase;
            padding: 15px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }


        tr:hover {
            background-color: #f1f1f1;
            transition: 0.3s ease;
        }

        .thumb {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
            display: block;
        }


        a {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .text-center {
            text-align: center;
        }

        .price{
            color: red;
            font-size: 1.1rem;
            font-weight: bold;
        }

    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Hình</th>
                <th>Mã</th>
                <th>Tên giày</th>
                <th>Màu</th>
                <th class="text-center">Size</th>
                <th>Giá</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($shoes as $s): ?>
                <tr>
                    <td>
                        <img class="thumb"
                            src="images/<?= htmlspecialchars($s->getImage(), ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($s->getName(), ENT_QUOTES, 'UTF-8') ?>">
                    </td>
                    <td>
                        <a href="index.php?controller=shoe&action=detail&id=<?= htmlspecialchars($s->getId(), ENT_QUOTES, 'UTF-8') ?>">
                            #<?= htmlspecialchars($s->getId(), ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </td>
                    <td><strong><?= htmlspecialchars($s->getName(), ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td><?= htmlspecialchars($s->getColor(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="text-center"><?= (int)$s->getSize() ?></td>
                    <td class="price"><?= number_format($s->getPrice(), 0, ',', '.') ?> <small>đ</small></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>