<?php
session_start();

// Kiểm tra xem đã đăng nhập chưa
if (!isset($_SESSION['user_logged'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập thành công</title>
</head>
<body>
    <h1>Chào mừng, <?php echo $_SESSION['user_logged']; ?>!</h1>
    <p>Bạn đã đăng nhập thành công vào hệ thống.</p>
    <a href="logout.php"><button>Đăng xuất</button></a>
</body>
</html>