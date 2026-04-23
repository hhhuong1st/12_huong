<aside class="sidebar">
    <div class="user-box">
        <?php 
        $avatarPath = 'assets/uploads/users/' . ($_SESSION['avatar'] ?? 'default.png');
        if (!file_exists($avatarPath) || empty($_SESSION['avatar'])) {
            $avatarPath = 'assets/uploads/users/default.png';
        }
        ?>
        <img src="<?= $avatarPath ?>" alt="Avatar">
        <p><?= htmlspecialchars($_SESSION['name'] ?? 'Admin') ?></p>
        <small><?= htmlspecialchars($_SESSION['role'] ?? 'User') ?></small>
    </div>
    <ul>
    <li><a href="index.php?page=users">Quản lý người dùng</a></li>
    <li><a href="index.php?page=products">Quản lý sản phẩm</a></li>
    <li><a href="index.php?page=auth&action=logout" style="color: #ef4444;">Đăng xuất</a></li>
    </ul>
</aside>