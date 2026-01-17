<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm - GET</title>
</head>
<body>
    <h2>Form Tìm Kiếm (GET)</h2>
    <form action="" method="GET">
        <input type="text" name="keyword" placeholder="Nhập từ khóa..." required>
        <button type="submit">Tìm kiếm</button>
    </form>

    <?php
    // Kiểm tra nếu người dùng đã nhấn submit (biến keyword tồn tại trên URL)
    if (isset($_GET['keyword'])) {
        $keyword = $_GET['keyword'];
        echo "<h3>Bạn đang tìm kiếm từ khóa: " . htmlspecialchars($keyword) . "</h3>";
    }
    ?>
</body>
</html>