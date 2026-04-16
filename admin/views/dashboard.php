<?php include __DIR__ . '/partials/header.php'; ?>

<div class="container">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <main class="content">

        <div class="stats">
            <div class="stat-box">
                <h3>Người dùng</h3>
                <p><?= $totalUsers ?></p>
            </div>

            <div class="stat-box">
                <h3>Sản phẩm</h3>
                <p><?= $totalProducts ?></p>
            </div>

            <div class="stat-box">
                <h3>Doanh thu</h3>
                <p><?= number_format($totalRevenue) ?> VND</p>
            </div>

            <div class="stat-box">
                <h3>Đơn hàng</h3>
                <p><?= $totalOrders ?></p>
            </div>
        </div>
    </main>
</div>

</body>
</html>