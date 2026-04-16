<h2>Chi tiết người dùng</h2>

<?php if ($user): ?>
    <p><b>Mã số:</b> <?= $user['id'] ?></p>
    <p><b>Tên đăng nhập:</b> <?= htmlspecialchars($user['username']) ?></p>

    <p><b>Họ tên:</b> <?= htmlspecialchars($user['fullname']) ?></p>
    <p><b>Email:</b> <?= htmlspecialchars($user['email']) ?></p>
<?php else: ?>
    <p>Không tìm thấy người dùng</p>
<?php endif; ?>

<a href="index.php?controller=user&action=index">← Quay lại</a>