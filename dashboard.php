<?php
session_start();


if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điều khiển</title>
</head>
<body>
    <h2>Trang Quản Trị</h2>
    <p>Xin chào, <strong><?php echo $_SESSION['user']; ?></strong></p>
    
    <hr>
    <a href="logout.php"><button>Đăng xuất</button></a>
</body>
</html>