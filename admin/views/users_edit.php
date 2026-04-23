<?php include __DIR__ . '/partials/header.php'; ?>

<div class="container">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <main class="content">
        <h2>Cập nhật người dùng</h2>

        <form class="form-box" action="index.php?page=users&action=update" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= htmlspecialchars($user['id'] ?? '') ?>">

            <label for="name">Họ tên</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>

            <label for="avatar">Ảnh đại diện (Avatar)</label>
            <?php if (!empty($user['avatar'])): ?>
                <img src="assets/uploads/users/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" width="80" style="display:block; margin-bottom:10px; border-radius:50%; object-fit:cover; height:80px;">
            <?php endif; ?>
            <input type="file" id="avatar" name="avatar" accept="image/*">

            <label for="username">Tên đăng nhập (Username)</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username'] ?? '') ?>" disabled style="background-color: #e2e8f0; color: #64748b;">

            <label for="role">Vai trò (Role)</label>
            <select id="role" name="role" style="width: 100%; padding: 12px 16px; margin-bottom: 24px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 1rem; background-color: #f8fafc;" required>
                <option value="user" <?= (isset($user['role']) && $user['role'] === 'user') ? 'selected' : '' ?>>Người dùng thường (User)</option>
                <option value="admin" <?= (isset($user['role']) && $user['role'] === 'admin') ? 'selected' : '' ?>>Quản trị viên (Admin)</option>
            </select>

            <button type="submit">Cập nhật</button>
        </form>
    </main>
</div>

</body>
</html>
