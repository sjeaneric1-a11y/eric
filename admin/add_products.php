<?php include "../config/db.php"; ?>

<form method="POST">
    <input name="name" placeholder="Product name"><br>
    <input name="price" placeholder="Price"><br>
    <button name="save">Save</button>
</form>

<?php
if(isset($_POST['save'])){
    $name = $_POST['name'];
    $price = $_POST['price'];

    mysqli_query($conn,
    "INSERT INTO products(name,price) VALUES('$name','$price')");

    echo "Product added!";
}
?>