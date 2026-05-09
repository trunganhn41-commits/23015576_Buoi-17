<?php
session_start();

// Thông tin tài khoản cố định
$valid_username = "admin";
$valid_password = "Admin@123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    // Kiểm tra không để trống
    if (empty($user) || empty($pass)) {
        die("Vui lòng không để trống tên đăng nhập hoặc mật khẩu.");
    }

    // Kiểm tra tài khoản
    if ($user === $valid_username && $pass === $valid_password) {
        // Tạo SESSION khi đăng nhập đúng
        $_SESSION['user_logged'] = $user;
        header("Location: success.php");
        exit();
    } else {
        // Thông báo lỗi khi đăng nhập sai
        echo "<h3>Sai tên đăng nhập hoặc mật khẩu!</h3>";
        echo "<a href='login.html'>Quay lại đăng nhập</a>";
    }
}
?>