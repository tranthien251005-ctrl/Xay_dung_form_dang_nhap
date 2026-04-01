<?php
session_start();

// Kiểm tra đã đăng nhập chưa
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chào Mừng</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <div class="welcome-container">
            <h1>Chào mừng, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <p>Đăng nhập thành công!</p>
            <p>Chào mừng bạn đến với hệ thống.</p>
            <a href="logout.php" class="logout-btn">Đăng Xuất</a>
        </div>
    </div>
</body>

</html>