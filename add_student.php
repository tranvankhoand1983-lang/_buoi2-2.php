<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Sinh Viên</title>
</head>
<body>
    <h2>Thêm Sinh Viên Mới</h2>
    
    <form action="" method="POST">
        <label>Họ tên:</label><br>
        <input type="text" name="fullname" required><br><br>

        <label>Mã sinh viên:</label><br>
        <input type="text" name="student_code" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit" name="btn_add">Thêm mới</button>
    </form>

    <hr>

    <?php
    // 2. Xử lý khi nhấn nút Thêm mới
    if (isset($_POST['btn_add'])) {
        
        // Nhúng file kết nối database
        require_once 'db_connect.php';

        // Lấy dữ liệu từ $_POST
        $name = $_POST['fullname'];
        $code = $_POST['student_code'];
        $mail = $_POST['email'];

        try {
            // Viết câu lệnh INSERT sử dụng Prepared Statement (dùng :param)
            $sql = "INSERT INTO students (fullname, student_code, email) 
                    VALUES (:fullname, :student_code, :email)";
            
            $stmt = $conn->prepare($sql);

            // Gán giá trị và Thực thi (Execute)
            $stmt->execute([
                ':fullname'     => $name,
                ':student_code' => $code,
                ':email'        => $mail
            ]);

            echo "<p style='color: green;'>Thêm sinh viên thành công!</p>";

        } catch (PDOException $e) {
            echo "<p style='color: red;'>Lỗi: " . $e->getMessage() . "</p>";
        }
    }
    ?>
</body>
</html>