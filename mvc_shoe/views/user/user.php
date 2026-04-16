<h2>Danh sách người dùng</h2>
<a href="index.php?controller=user&action=create">+ Thêm người dùng</a>
<br><br>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Họ tên</th>
        <th>Email</th>
        <th>Chi tiết</th>
    </tr>

    <?php foreach ($users as $u): ?>
        <tr>
            <td>
                <a href="index.php?controller=user&action=detail&id=<?= $u['id'] ?>">
                    <?= $u['id'] ?>
                </a>
            </td>

            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['fullname']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>

            <td>
                <a href="index.php?controller=user&action=edit&id=<?= $u['id'] ?>">Sửa</a> |
                <a onclick="return confirm('Xóa sinh viên này?')" 
                   href="index.php?controller=user&action=delete&id=<?= $u['id'] ?>">
                   Xóa
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>