<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit();
}

$USER_ID = $_SESSION['user_id'];
$stmt = $con->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $USER_ID);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>طلباتي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h3 class="text-center mb-4">طلباتي السابقة</h3>

        <?php if ($orders->num_rows == 0): ?>
            <p class="text-center">لا يوجد لديك طلبات سابقة.</p>
        <?php else: ?>
            <table class="table table-bordered bg-white text-center">
                <thead class="table-dark">
                    <tr>
                        <th>رقم الطلب</th>
                        <th>الإجمالي</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $orders->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $order['id']; ?></td>
                            <td><?php echo $order['total_price']; ?>$</td>
                            <td><?php echo $order['status']; ?></td>
                            <td><?php echo $order['created_at']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="text-center mt-3">
            <a href="shop.php" class="btn btn-secondary">العودة للتسوق</a>
        </div>
    </div>
</body>
</html>