<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cart = $_SESSION['cart'] ?? []; // SAFE CHECK

$total = 0;
?>

<h2>💳 MoMo Payment</h2>

<?php if(empty($cart)){ ?>

    <p>🛒 Cart is empty</p>

<?php } else { ?>

    <?php foreach($cart as $item){ 
        $total += $item['price'];
    ?>

        <p>
            <?php echo $item['name']; ?> - 
            <?php echo $item['price']; ?> RWF
        </p>

    <?php } ?>

    <hr>

    <h3>Total: <?php echo $total; ?> RWF</h3>

    <form method="POST">
        <input type="text" name="phone" placeholder="0796065329" required>
        <button type="submit">Pay with MoMo</button>
    </form>

<?php } ?>
<br><br>
<a href="logout.php">🚪 Logout</a>