<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký thành viên</title>
</head>
<body>
    <h2>Đăng ký tài khoản</h2>
    <form action="" method="POST">
        <div>
            <label>Email:</label><br>
            <input type="email" name="email" required placeholder="Nhập email của bạn">
        </div>
        <br>
        <div>
            <label>Mật khẩu:</label><br>
            <input type="password" name="password" required placeholder="Nhập mật khẩu">
        </div>
        <br>
        <button type="submit" name="btn_register">Đăng ký</button>
    </form>

    <hr>

    <?php
    if (isset($_POST['btn_register'])) {
        require_once 'db_connect.php';
        $email = $_POST['email'];
        $plain_password = $_POST['password'];
        $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

        try {
            $check_sql = "SELECT id FROM students WHERE email = :email";
            $check_stmt = $conn->prepare($check_sql);
            $check_stmt->execute([':email' => $email]);

            if ($check_stmt->rowCount() > 0) {
                echo "<p style='color: red;'>Email này đã được đăng ký rồi!</p>";
            } else {
                $sql = "INSERT INTO students (email, password) VALUES (:email, :password)";
                $stmt = $conn->prepare($sql);
                
                $stmt->execute([
                    ':email'    => $email,
                    ':password' => $hashed_password
                ]);

                echo "<p style='color: green;'>Đăng ký tài khoản thành công!</p>";
            }

        } catch (PDOException $e) {
            echo "<p style='color: red;'>Lỗi: " . $e->getMessage() . "</p>";
        }
    }
    ?>
</body>
</html>