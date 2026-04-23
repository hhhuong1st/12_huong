<?php include __DIR__ . '/partials/header.php'; ?>

<div class="container">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <main class="content">
        <div class="page-head">
            <h2>Danh sách sản phẩm</h2>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a class="btn" href="index.php?page=products&action=create">+ Thêm mới</a>
            <?php endif; ?>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Ngày tạo</th>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <th>Hành động</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= htmlspecialchars($product['id']) ?></td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= number_format((float)$product['price']) ?> VNĐ</td>
                            <td><?= htmlspecialchars($product['created_at']) ?></td>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <td>
                                    <a href="index.php?page=products&action=edit&id=<?= $product['id'] ?>">Sửa</a>
                                    |
                                    <a href="index.php?page=products&action=delete&id=<?= $product['id'] ?>"
                                       onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này không?');">
                                        Xóa
                                    </a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ? 5 : 4 ?>">Chưa có dữ liệu sản phẩm.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>

</body>
</html>
