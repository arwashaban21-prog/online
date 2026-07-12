<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit();
}

$USER_ID = $_SESSION['user_id'];

// 1. جيبي كل منتجات عربة هاد المستخدم
$stmt = $con->prepare("SELECT * FROM addcard WHERE user_id = ?");
$stmt->bind_param("i", $USER_ID);
$stmt->execute();
$cartItems = $stmt->get_result();

if ($cartItems->num_rows == 0) {
    echo "<h3 style='text-align:center; margin-top:50px;'>عربتك فارغة، لا يوجد منتجات لإتمام الطلب.</h3>";
    echo "<p style='text-align:center;'><a href='shop.php'>العودة للتسوق</a></p>";
    exit();
}

// 2. احسبي السعر الإجمالي
$total = 0;
$items = [];
while ($row = $cartItems->fetch_assoc()) {
    $priceNumber = (float) preg_replace('/[^0-9.]/', '', $row['price']);
    $total += $priceNumber;
    $items[] = $row;
}

// 3. أنشئي سجل جديد بجدول orders
$statusDefault = 'pending';
$orderStmt = $con->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, ?)");
$orderStmt->bind_param("ids", $USER_ID, $total, $statusDefault);
$orderStmt->execute();
$orderId = $con->insert_id;

// 4. سجلي كل منتج بجدول order_details
foreach ($items as $item) {
    $priceNumber = (float) preg_replace('/[^0-9.]/', '', $item['price']);
    $quantity = 1;
    $productId = $item['product_id'];
    $detailStmt = $con->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $detailStmt->bind_param("iiid", $orderId, $productId, $quantity, $priceNumber);
    $detailStmt->execute();
}

// 5. فرغي عربة هاد المستخدم بعد ما تحول لطلب
$clearStmt = $con->prepare("DELETE FROM addcard WHERE user_id = ?");
$clearStmt->bind_param("i", $USER_ID);
$clearStmt->execute();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تم الطلب</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 text-center">
        <div class="alert alert-success">
            تم إنشاء طلبك بنجاح! رقم الطلب: <?php echo $orderId; ?><br>
            الإجمالي: <?php echo $total; ?>$
        </div>
        <a href="my_orders.php" class="btn btn-primary">عرض طلباتي</a>
        <a href="shop.php" class="btn btn-secondary">متابعة التسوق</a>
    </div>
</body>
</html>