<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Cập nhật sinh viên #<?= $sinhvien['MaSo'] ?></h2>
    <form method="post">
        Họ tên: <input name="HoTen" required maxlength="30" value="<?= htmlspecialchars($sinhvien['HoTen']) ?>"><br><br>
        Ngày sinh: <input type="date" name="NgaySinh" required value="<?= $sinhvien['NgaySinh'] ?>"><br><br>
        Giới tính:
        <select name="GioiTinh" required>
            <option value="Nam" <?= $sinhvien['GioiTinh'] == 'Nam' ? 'selected' : '' ?>>Nam</option>
            <option value="Nữ" <?= $sinhvien['GioiTinh'] == 'Nữ' ? 'selected' : '' ?>>Nữ</option>
        </select><br><br>
        Nơi sinh: <input name="NoiSinh" required maxlength="50" value="<?= htmlspecialchars($sinhvien['NoiSinh']) ?>"><br><br>
        <button type="submit">Cập nhật</button>
        <a href="index.php?controller=sinhvien&action=index">Hủy</a>
    </form>
</body>
</html>