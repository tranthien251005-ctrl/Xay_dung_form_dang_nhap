<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validate dữ liệu
$errors = [];

if (empty($username)) {
    $errors[] = "Tên đăng nhập không được để trống";
} elseif (strlen($username) < 3) {
    $errors[] = "Tên đăng nhập phải có ít nhất 3 ký tự";
} elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    $errors[] = "Tên đăng nhập chỉ được chứa chữ cái, số và dấu gạch dưới";
}

if (empty($password)) {
    $errors[] = "Mật khẩu không được để trống";
} elseif (strlen($password) < 6) {
    $errors[] = "Mật khẩu phải có ít nhất 6 ký tự";
}

if ($password !== $confirm_password) {
    $errors[] = "Mật khẩu xác nhận không khớp";
}

if (!empty($errors)) {
    $error_msg = implode(", ", $errors);
    header("Location: register.php?error=" . urlencode($error_msg));
    exit();
}

$conn = getConnection();

// Kiểm tra username đã tồn tại chưa
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $stmt->close();
    $conn->close();
    header("Location: register.php?error=Tên đăng nhập đã tồn tại");
    exit();
}
$stmt->close();

// Hash mật khẩu trước khi lưu
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Thêm user mới
$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashed_password);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header("Location: index.php?success=Đăng ký thành công! Vui lòng đăng nhập.");
    exit();
} else {
    $error = "Đăng ký thất bại: " . $conn->error;
    $stmt->close();
    $conn->close();
    header("Location: register.php?error=" . urlencode($error));
    exit();
}
