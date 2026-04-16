<aside class="sidebar">
    <ul>
    <li><a href="index.php?page=dashboard">Bảng điều khiển</a></li>
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <li><a href="index.php?page=users">Quản lý người dùng</a></li>
    <?php endif; ?>
    <li><a href="index.php?page=products">Quản lý sản phẩm</a></li>
    </ul>
</aside>