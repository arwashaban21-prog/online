<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر الندى </title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="index.css">
   </head>
  <body>

 <header class="custom-header">
   <div class="brand-container">
    <h1 class="site-title">متجر الندى</h1>
    <img src="img/shopping.png" alt="logo" class="site-logo">
        </div>
        
        <div class="search-container">
            <form action="" method="get" class="search-form">
             <input type="text" name="search_word" placeholder="ادخل كلمة البحث..." class="search-input">
             <button type="submit" name="btn_search" class="search-btn">بحث</button>
            </form>
        </div>
    </header>

    <div class="container my-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold m-0" style="color: #e260d7;">أحدث المنتجات</h3>
            <div>
                <a href="register.php" class="btn btn-primary btn-sm me-1 fw-bold">Register</a>
                <a href="login.php" class="btn btn-success btn-sm fw-bold">Login</a>
            </div>
        </div>
      <hr class="mb-5">

        <div class="row row-cols-1 row-cols-md-3 g-4">
            
            <?php
            // تضمين ملف الاتصال بقاعدة البيانات الخاص بكِ
            include('config.php');
            
            // استعلام جلب المنتجات المرفوعة من جدول prod
            if (isset($_GET['btn_search']) && !empty($_GET['search_word'])) {
                $search = mysqli_real_escape_string($con, $_GET['search_word']);
                $result = mysqli_query($con, "SELECT * FROM prod WHERE name LIKE '%$search%'");
            } else {
                $result = mysqli_query($con, "SELECT * FROM prod");
           }
            while($row = mysqli_fetch_array($result)){
                echo "
                <div class='col'>
                    <div class='card h-100 style-card'>
                        <img src='$row[image]' class='card-img-top' alt='$row[name]'>
                        <div class='card-body'>
                            <h5 class='card-title fw-bold mb-1'>$row[name]</h5>
                            <p class='text-muted small mb-3'>ملابس متوفرة</p>
                            <p class='card-text my-1 text-danger fw-bold'>السعر: $row[price] </p>
                        </div>
                    </div>
                </div>
                ";
            }
            ?>

        </div>
    </div>

</body>
</html>