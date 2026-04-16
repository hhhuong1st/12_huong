<?php include __DIR__ . '/partials/header.php'; ?>

<div class="container">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <main class="content">
        <h2>Thêm mới sản phẩm</h2>

        <form class="form-box" action="index.php?page=products&action=store" method="POST">
            <label for="name">Tên sản phẩm</label>
            <input type="text" id="name" name="name" required>

            <label for="price">Giá sản phẩm</label>
            <input type="number" id="price" name="price" min="0" step="0.01" required>

            <button type="submit">Thêm mới</button>
        </form>
    </main>
</div>

</body>
</html>
