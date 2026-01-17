<?php
session_start();


if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    
   
    $_SESSION['cart'][] = $product_id;
    
 
    header("Location: cart.php");
    exit();
}


if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng đơn giản</title>
</head>
<body>
    <h2>Danh sách sản phẩm</h2>
    <ul>
        <li>Sản phẩm A (ID: 101) 
            <form method="POST" style="display:inline;"><input type="hidden" name="product_id" value="101"><button name="add_to_cart">Thêm</button></form>
        </li>
        <li>Sản phẩm B (ID: 102) 
            <form method="POST" style="display:inline;"><input type="hidden" name="product_id" value="102"><button name="add_to_cart">Thêm</button></form>
        </li>
    </ul>

    <hr>
    <h3>Giỏ hàng của bạn:</h3>
    <?php if (empty($_SESSION['cart'])): ?>
        <p>Giỏ hàng đang trống.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($_SESSION['cart'] as $item): ?>
                <li>Sản phẩm ID: <?php echo htmlspecialchars($item); ?></li>
            <?php endforeach; ?>
        </ul>
        <form method="POST"><button name="clear_cart">Xóa sạch giỏ hàng</button></form>
    <?php endif; ?>
</body>
</html>