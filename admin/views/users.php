<?php include __DIR__ . '/partials/header.php'; ?>

<div class="container">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <main class="content">
        <div class="page-head">
            <h2>Quản lý người dùng</h2>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a class="btn" href="index.php?page=users&action=create">+ Thêm mới</a>
            <?php endif; ?>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Avatar</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Tài khoản</th>
                    <th>Quyền</th>
                    <th>Ngày tạo</th>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <th>Hành động</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= htmlspecialchars($user['id']) ?></td>
                            <td>
                                <?php if (!empty($user['avatar'])): ?>
                                    <img src="assets/uploads/users/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" width="40" height="40" style="border-radius:50%; object-fit:cover;">
                                <?php else: ?>
                                    <img src="assets/uploads/users/default.png" alt="Default Avatar" width="40" height="40" style="border-radius:50%; object-fit:cover; background:#ccc;">
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($user['name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($user['email'] ?? '') ?></td>
                            <td><?= htmlspecialchars($user['username'] ?? '') ?></td>
                            <td><?= htmlspecialchars($user['role'] ?? '') ?></td>
                            <td><?= htmlspecialchars($user['created_at'] ?? '') ?></td>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <td>
                                <a href="index.php?page=users&action=edit&id=<?= $user['id'] ?>">Sửa</a>
                                |
                                <a href="index.php?page=users&action=delete&id=<?= $user['id'] ?>"
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này?');">Xóa</a>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ? 8 : 7 ?>">Chưa có dữ liệu người dùng.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>

</body>
</html>
