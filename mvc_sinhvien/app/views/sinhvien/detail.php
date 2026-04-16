<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Chi tiết sinh viên</h2>
    <?php if ($sinhvien): ?>
        <p><b>Mã số:</b> <?= $sinhvien['MaSo'] ?></p>
        <p><b>Họ tên:</b> <?= htmlspecialchars($sinhvien['HoTen']) ?></p>
        <p><b>Ngày sinh:</b> <?= $sinhvien['NgaySinh'] ?></p>
        <p><b>Giới tính: </b> <?= htmlspecialchars($sinhvien['GioiTinh']) ?></p>
        <p><b>Nơi sinh:</b> <?= htmlspecialchars($sinhvien['NoiSinh']) ?></p>
    <?php else: ?>
        <p>Không tìm thấy sinh viên!</p>
    <?php endif; ?>
    <a href="index.php?controller=sinhvien&action=index">< Quay lại</a>
</body>
</html>