<?php include __DIR__ . '/partials/header.php'; ?>

<div class="container">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <main class="content">
        <h2>Thêm mới người dùng</h2>

        <form class="form-box" action="index.php?page=users&action=store" method="POST" enctype="multipart/form-data">
            <label for="name">Họ tên</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="avatar">Ảnh đại diện (Avatar)</label>
            <input type="file" id="avatar" name="avatar" accept="image/*">

            <label for="username">Tên đăng nhập (Username)</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Mật khẩu (Password)</label>
            <input type="password" id="password" name="password" required>

            <label for="role">Vai trò (Role)</label>
            <select id="role" name="role" style="width: 100%; padding: 12px 16px; margin-bottom: 24px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 1rem; background-color: #f8fafc;" required>
                <option value="user">Người dùng thường (User)</option>
                <option value="admin">Quản trị viên (Admin)</option>
            </select>

            <button type="submit">Thêm mới</button>
        </form>
    </main>
</div>

</body>
</html>
