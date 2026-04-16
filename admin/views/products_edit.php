<?php include __DIR__ . '/partials/header.php'; ?>

<div class="container">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <main class="content">
        <h2>Cập nhật sản phẩm</h2>

        <form class="form-box" action="index.php?page=products&action=update" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($product['id']) ?>">

            <label for="name">Tên sản phẩm</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

            <label for="price">Giá sản phẩm</label>
            <input type="number" id="price" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>

            <button type="submit">Cập nhật</button>
        </form>
    </main>
</div>

</body>
</html>
