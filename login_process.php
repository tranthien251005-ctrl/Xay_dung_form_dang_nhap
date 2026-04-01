<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Kiểm tra dữ liệu nhập
if (empty($username) || empty($password)) {
    header("Location: index.php?error=Vui lòng nhập đầy đủ thông tin");
    exit();
}

$conn = getConnection();

// Chuẩn bị truy vấn để tránh SQL injection
$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Kiểm tra mật khẩu đã hash
    if (password_verify($password, $user['password'])) {
        // Đăng nhập thành công
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        $stmt->close();
        $conn->close();

        header("Location: welcome.php");
        exit();
    }
}

// Đăng nhập thất bại
$stmt->close();
$conn->close();

header("Location: index.php?error=Tên đăng nhập hoặc mật khẩu không đúng");
exit();
