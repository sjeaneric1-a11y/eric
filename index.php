<?php
session_start();
include "config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Food Shop</title>

<style>
body{
    font-family: Arial;
    margin:0;
    background:#f5f5f5;
}

.header{
    background:#ff5e62;
    color:white;
    padding:15px;
    text-align:center;
    font-size:24px;
}

.container{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px,1fr));
    gap:20px;
    padding:20px;
}

.card{
    background:white;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
    overflow:hidden;
    text-align:center;
}

.card img{
    width:100%;
    height:150px;
    object-fit:cover;
}

.card h3{
    margin:10px 0;
}

.price{
    color:green;
    font-weight:bold;
}

button{
    background:#ff5e62;
    color:white;
    border:none;
    padding:10px;
    width:100%;
    cursor:pointer;
}

button:hover{
    background:#ff3b3f;
}

a{
    text-decoration:none;
    display:block;
    margin:20px;
    text-align:center;
    font-weight:bold;
}
</style>

</head>

<body>

<div class="header">
🍔 Food Shop
</div>

<div class="container">

<?php
$sql = "SELECT * FROM ibiribwa";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
?>

<div class="card">

    <!-- ✅ FIXED IMAGE (ONLY ONE + SAFE) -->
    <img src="<?php echo $row['image']; ?>" 
         onerror="this.src='https://via.placeholder.com/300x200?text=Food';">

    <h3><?php echo $row['name']; ?></h3>

    <p class="price"><?php echo $row['price']; ?> RWF</p>

    <form method="POST" action="script.php">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <input type="hidden" name="name" value="<?php echo $row['name']; ?>">
        <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
        <input type="hidden" name="image" value="<?php echo $row['image']; ?>">

        <button name="add_to_cart">🛒 Add to Cart</button>
    </form>

</div>

<?php } ?>

</div>

<a href="cart.php">👉 Go to Cart</a>

</body>
</html>