<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
</head>
<body>
    <h2>Đăng nhập hệ thống</h2>
    <form action="" method="POST">
        <div>
            <label>Email:</label><br>
            <input type="email" name="email" required>
        </div>
        <br>
        <div>
            <label>Mật khẩu:</label><br>
            <input type="password" name="password" required>
        </div>
        <br>
        <button type="submit" name="btn_login">Đăng nhập</button>
    </form>

    <?php
    if (isset($_POST['btn_login'])) {
        require_once 'db_connect.php';

        $email_input = $_POST['email'];
        $pass_input = $_POST['password'];

        try {
            // 1. Query DB tìm dòng có email trùng khớp
            $sql = "SELECT * FROM students WHERE email = :email";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':email' => $email_input]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user) {
                if (password_verify($pass_input, $user['password'])) {
                    $_SESSION['user'] = $user['email'];
                    $_SESSION['fullname'] = $user['fullname']; 
                    header("Location: dashboard.php");
                    exit();
                } else {
                    echo "<p style='color: red;'>Sai email hoặc mật khẩu!</p>";
                }
            } else {
                echo "<p style='color: red;'>Sai email hoặc mật khẩu!</p>";
            }
        } catch (PDOException $e) {
            echo "Lỗi: " . $e->getMessage();
        }
    }
    ?>
</body>
</html>