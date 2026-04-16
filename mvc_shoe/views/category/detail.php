<h2>Chi tiết loại giày</h2>

<?php if ($category): ?>
    <p><b>Mã số:</b> <?= $category['id'] ?></p>
    <p><b>Tên loại:</b> <?= htmlspecialchars($category['name']) ?></p>
    <p><b>Mô tả:</b> <?= htmlspecialchars($category['description']) ?></p>
<?php else: ?>
    <p>Không tìm thấy loại giày!</p>
<?php endif; ?>

<a href="index.php?controller=category&action=index">Quay lại</a>
