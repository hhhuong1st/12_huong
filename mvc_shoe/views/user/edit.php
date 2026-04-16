<h2>Cập nhật người dùng #<?= $user['id'] ?></h2>

<form method="post">
    Tên đăng nhập: <input name="username" required maxlength="30" 
                          value="<?= htmlspecialchars($user['username']) ?>"><br><br>

    Mật khẩu: <input type="password" name="password" required 
                     value="<?= htmlspecialchars($user['password']) ?>"><br><br>

    Họ tên: <input name="fullname" required maxlength="50" 
                   value="<?= htmlspecialchars($user['fullname']) ?>"><br><br>

    Email: <input name="email" required maxlength="50" 
                  value="<?= htmlspecialchars($user['email']) ?>"><br><br>

    <button type="submit">Cập nhật</button>
    <a href="index.php?controller=user&action=index">Hủy</a>
</form>