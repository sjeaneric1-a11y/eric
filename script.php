<?php
session_start();

// INIT CART
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// ➕ ADD TO CART
if(isset($_POST['add_to_cart'])){

    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];

    if(isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id]['qty'] += 1;
    } else {
        $_SESSION['cart'][$id] = [
            'name' => $name,
            'price' => $price,
            'qty' => 1
        ];
    }

    header("Location: index.php");
    exit();
}

// ➕ INCREASE
if(isset($_GET['increase'])){
    $id = $_GET['increase'];
    if(isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id]['qty']++;
    }
    header("Location: cart.php");
    exit();
}

// ➖ DECREASE
if(isset($_GET['decrease'])){
    $id = $_GET['decrease'];

    if(isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id]['qty']--;

        if($_SESSION['cart'][$id]['qty'] <= 0){
            unset($_SESSION['cart'][$id]);
        }
    }

    header("Location: cart.php");
    exit();
}

// ❌ REMOVE
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);

    header("Location: cart.php");
    exit();
}
?>