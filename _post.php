<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký - POST</title>
</head>
<body>
    <h2>Form Đăng Ký (POST)</h2>
    <form action="" method="POST">
        <div>
            <label>Tên đăng nhập:</label><br>
            <input type="text" name="fullname" required>
        </div>
        <br>
        <div>
            <label>Mật khẩu:</label><br>
            <input type="password" name="password" required>
        </div>
        <br>
        <button type="submit">Gửi thông tin</button>
    </form>

    <?php
    // Kiểm tra nếu có dữ liệu gửi lên bằng phương thức POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['fullname'];
        // Lưu ý: Không hiển thị mật khẩu ra màn hình vì lý do bảo mật
        echo "<h3>Đã nhận thông tin của: " . htmlspecialchars($name) . "</h3>";
    }
    ?>
</body>
</html>