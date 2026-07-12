<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit();
}

if (isset($_POST['add'])) {
    $PRODUCT_ID = $_POST['id'];
    $NAME = $_POST['name'];
    $PRICE = $_POST['price'];
    $USER_ID = $_SESSION['user_id'];

    $stmt = $con->prepare("INSERT INTO addcard (name, price, user_id, product_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $NAME, $PRICE, $USER_ID, $PRODUCT_ID);
    $stmt->execute();

    header('location: card.php');
    exit();
}
?>