<h2>Danh mục giày</h2>
<a href="index.php?controller=category&action=create">+ Thêm loại giày</a>
<br><br>
<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Tên loại</th>
        <th>Mô tả</th>
        <th colspan="2">Chi tiết</th>
    </tr>
    <?php foreach ($categories as $c): ?>
    <tr>
        <td>
            <a href="index.php?controller=category&action=detail&id=<?= $c['id'] ?>">
                <?= $c['id'] ?>
            </a>
        </td>
        <td><?= htmlspecialchars($c['name']) ?></td>
        <td><?= htmlspecialchars($c['description']) ?></td>
        <td>
            <a href="index.php?controller=category&action=edit&id=<?= $c['id'] ?>">Sửa</a> |
            <a onclick="return confirm('Xóa sinh viên này?')" 
               href="index.php?controller=category&action=delete&id=<?= $c['id'] ?>">Xóa</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
