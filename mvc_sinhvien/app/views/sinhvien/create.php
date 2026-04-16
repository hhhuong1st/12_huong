<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Thêm sinh viên</h2>
    <form method="post">
        Họ tên: <input name="HoTen" required maxlength="30"><br><br>
        Ngày sinh: <input type="date" name="NgaySinh" required><br><br>
        Giới tính:
        <select name="GioiTinh" required>
            <option value="Nam">Nam</option>
            <option value="Nữ">Nữ</option>
        </select><br><br>
        Nơi sinh: <input name="NoiSinh" required maxlength="50"><br><br>
        <button type="submit">Lưu</button>
        <a href="index.php?controller=sinhvien&action=index">Hủy</a>
    </form>
</body>
</html>