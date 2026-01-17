<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên</title>
    <style>
        table { width: 80%; border-collapse: collapse; margin: 20px 0; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn-edit { color: blue; text-decoration: none; }
        .btn-delete { color: red; text-decoration: none; margin-left: 10px; }
    </style>
</head>
<body>
    <h2>Danh sách sinh viên</h2>
    <a href="add_student.php"> + Thêm sinh viên mới</a>

    <?php
    // 1. Kết nối DB
    require_once 'db_connect.php';

    try {
        // 2. Viết câu lệnh SELECT
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();

        // 3. Lấy dữ liệu về mảng sử dụng fetchAll
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($students) > 0) {
            // 4. Đổ dữ liệu ra bảng HTML
            echo "<table>";
            echo "<thead>
                    <tr>
                        <th>ID</th>
                        <th>Họ tên</th>
                        <th>Mã SV</th>
                        <th>Email</th>
                        <th>Hành động</th>
                    </tr>
                  </thead>";
            echo "<tbody>";

            foreach ($students as $student) {
                echo "<tr>";
                echo "<td>" . $student['id'] . "</td>";
                // Sử dụng htmlspecialchars để hiển thị an toàn (chống XSS)
                echo "<td>" . htmlspecialchars($student['fullname']) . "</td>";
                echo "<td>" . htmlspecialchars($student['student_code']) . "</td>";
                echo "<td>" . htmlspecialchars($student['email']) . "</td>";
                
                // 5. Cột Hành động (Nâng cao)
                echo "<td>
                        <a href='#' class='btn-edit'>Sửa</a>
                        <a href='#' class='btn-delete' onclick='return confirm(\"Xác nhận xóa?\")'>Xóa</a>
                      </td>";
                echo "</tr>";
            }

            echo "</tbody>";
            echo "</table>";
        } else {
            echo "<p>Danh sách trống.</p>";
        }
    } catch (PDOException $e) {
        echo "Lỗi: " . $e->getMessage();
    }
    ?>
</body>
</html>