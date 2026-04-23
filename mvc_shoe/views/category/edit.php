<h2>Cập nhật loại giày #<?= $category['id'] ?></h2>

<form method="post">
    Tên loại: <input name="name" required maxlength="30"
                 value="<?= htmlspecialchars($category['name']) ?>"><br><br>
    Mô tả: <input name="description" required maxlength="50"
                 value="<?= htmlspecialchars($category['description']) ?>"><br><br>
    <button type="submit">Cập nhật</button>
    <a href="index.php?controller=category&action=index">Hủy</a>
</form>
