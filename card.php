<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri&family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عربتي | منتجاتي</title>
    <style>
        h3 {
            font-family: 'Cairo', sans-serif;
            font-weight: bold;
        }
        main {
            width: 50%; 
            margin-top: 30px;
        }
        table {
            box-shadow: 1px 1px 10px silver;
        }
        thead {
            background-color: gray;
            color: white;
            text-align: center;
        }
        tbody {
            text-align: center;
        }
    </style>
</head>
<body>
    <center>
        <h3>منتجاتك المحجوزة</h3>
    </center>

    <center>
    <main>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Product Name</th>
                    <th scope="col">Product Price</th>
                    <th scope="col">Delete Product</th>
                </tr>
            </thead>
            <tbody>
            <?php
            session_start();
            include('config.php');

            if (!isset($_SESSION['user_id'])) {
                header('location: login.php');
                exit();
            }

            $USER_ID = $_SESSION['user_id'];
            $stmt = $con->prepare("SELECT * FROM addcard WHERE user_id = ?");
            $stmt->bind_param("i", $USER_ID);
            $stmt->execute();
            $result = $stmt->get_result();

            while($row = mysqli_fetch_array($result)){
                echo "
                <tr> 
                    <td>{$row['name']}</td>
                    <td>{$row['price']}</td>
                    <td><a href='del_card.php?id={$row['id']}' class='btn btn-danger'>ازالة</a></td>
                </tr>
                ";
            }
            ?>
            </tbody>
        </table>
    </main>
    </center>

    <br>
    <center>
        <a href="checkout.php" class="btn btn-success">إتمام الطلب</a>
        <a href="shop.php" class="btn btn-primary">الرجوع لصفحة المنتجات</a>
    </center>
</body>
</html>