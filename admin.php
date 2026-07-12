<?php
session_start();

// التحقق: هل المستخدم مسجل دخول؟
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// التحقق: هل هو أدمن فعلاً؟
if ($_SESSION['role'] !== 'admin') {
    header("Location: shop.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri&family=Cairo:wght@200..900&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shope online | اضافة منتجات</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>
    <div class="text-end" style="padding: 10px 20px;">
        <a href="logout.php" style="text-decoration: none; background-color: #dc3545; color: white; padding: 8px 15px; border-radius: 5px; font-weight: bold;">تسجيل خروج</a>
    </div>
    <center>
        <div class="main">
            <form action="insert.php" method="post" enctype="multipart/form-data">
                <h2>تسوق اونلاين معنا</h2>
                <img src="logo.png" alt="logo" width="250px">
                <input type="text" name='name' placeholder="اسم المنتج">
                <br>
                <input type="text" name='price' placeholder="سعر المنتج">
                <br>
                <input type="file" id="file" name='image' style='display:none;'>
                <label for="file">اختيار صورة للمنتج</label>
                <button name='upload'>رفع المنتج</button>
                <br><br>
                <a href="products.php">عرض كل المنتجات</a>
            </form>
        </div>
    </center>
</body>

</html>