<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Danh sách sinh viên</h2>
    <a href="index.php?controller=sinhvien&action=create">+ Thêm sinh viên</a> 
    <table border="1" cellpadding="6">
        <tr>
            <th>Mã số</th><th>Họ tên</th><th>Ngày sinh</th>
            <th>Giới tính</th><th>Nơi sinh</th><th>Thao tác</th>
        </tr>
        <?php foreach($sinhviens as $sv): ?>
        <tr>
            <td><?= $sv['MaSo'] ?></td> 
            <td><?= htmlspecialchars($sv['HoTen']) ?></td> 
            <td><?= $sv['NgaySinh'] ?></td> 
            <td><?= htmlspecialchars($sv['GioiTinh']) ?></td>
            <td><?= htmlspecialchars($sv['NoiSinh']) ?></td> 
            <td>
                <a href="index.php?controller=sinhvien&action=detail&id=<?= $sv['MaSo'] ?>">Xem</a> |
                <a href="index.php?controller=sinhvien&action=edit&id=<?= $sv['MaSo'] ?>">Sửa</a> |
                <a href="index.php?controller=sinhvien&action=delete&id=<?= $sv['MaSo'] ?>" onclick="return confirm('Xóa sinh viên này?')">Xóa</a> 
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>