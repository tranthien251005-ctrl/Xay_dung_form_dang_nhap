<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: welcome.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <div class="form-container">
            <h2>Đăng Ký Tài Khoản</h2>

            <?php if (isset($_GET['error'])): ?>
                <div class="message error">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <form action="register_process.php" method="POST">
                <div class="form-group">
                    <label for="username">Tên đăng nhập:</label>
                    <input type="text" id="username" name="username" required
                        placeholder="Nhập tên đăng nhập (tối thiểu 3 ký tự)">
                </div>

                <div class="form-group">
                    <label for="password">Mật khẩu:</label>
                    <input type="password" id="password" name="password" required
                        placeholder="Nhập mật khẩu (tối thiểu 6 ký tự)">
                </div>

                <div class="form-group">
                    <label for="confirm_password">Xác nhận mật khẩu:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required
                        placeholder="Nhập lại mật khẩu">
                </div>

                <button type="submit">Đăng Ký</button>
            </form>

            <div class="register-link">
                Đã có tài khoản? <a href="index.php">Đăng nhập</a>
            </div>
        </div>
    </div>
</body>

</html>