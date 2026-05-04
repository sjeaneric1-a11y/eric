<?php
include "config/db.php";
session_start();

/*
---------------------------------
ADD TO CART
---------------------------------
*/
if(isset($_POST['add_to_cart'])){

    $izina = $_POST['izina'];
    $igiciro = $_POST['igiciro'];
    $umubare = 1;
    $total = $igiciro * $umubare;

    $sql = "INSERT INTO ubishaka (izina, igiciro, umubare, total)
            VALUES ('$izina', '$igiciro', '$umubare', '$total')";

    mysqli_query($conn, $sql);

    header("Location: index.php");
    exit();
}

/*
---------------------------------
DELETE FROM CART
---------------------------------
*/
if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM ubishaka WHERE id=$id");

    header("Location: cart.php");
    exit();
}

/*
---------------------------------
ADD FOOD (ADMIN SIMPLE)
---------------------------------
*/
if(isset($_POST['add_food'])){

    $name = $_POST['name'];
    $price = $_POST['price'];

    $sql = "INSERT INTO ibiribwa (izina, igiciro)
            VALUES ('$name', '$price')";

    mysqli_query($conn, $sql);

    header("Location: admin/dashboard.php");
    exit();
}
?>