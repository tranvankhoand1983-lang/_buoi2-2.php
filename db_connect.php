<?php
// 1. Khai báo các thông số kết nối
$host = "localhost";
$dbname = "buoi2_php";
$username = "root";
$password = ""; // Nếu bạn dùng XAMPP mặc định thì pass là rỗng, MAMP là 'root'

try {
    // 2. Thiết lập kết nối sử dụng PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // 3. Cấu hình PDO để ném ra ngoại lệ (exception) khi có lỗi xảy ra
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Nếu kết nối thành công, không echo gì cả theo đúng yêu cầu
} catch (PDOException $e) {
    // 4. Sử dụng try...catch để bắt lỗi và hiển thị thông báo thân thiện
    // Bạn có thể ghi log lỗi thật ($e->getMessage()) ra file để kiểm tra sau
    die("Hệ thống đang bảo trì, vui lòng quay lại sau.");
}
?>