<?php
session_start();

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<h2>🛒 Cart</h2>

<?php if(empty($cart)) { ?>

    <p>Cart is empty</p>

<?php } else { ?>

<?php foreach($cart as $id => $item) {

    $qty = $item['qty'] ?? 1;
    $price = $item['price'];
    $subtotal = $price * $qty;
    $total += $subtotal;
?>

<div style="border:1px solid #ccc; padding:10px; margin:10px; display:flex; gap:10px; align-items:center;">

    <!-- IMAGE (FIXED) -->
    <img src="<?php echo $item['image']; ?>" width="80"
         onerror="this.src='https://via.placeholder.com/80'">

    <div>

        <h3><?php echo $item['name']; ?></h3>

        <p>Price: <?php echo $price; ?> RWF</p>

        <p>Qty: <?php echo $qty; ?></p>

        <a href="script.php?increase=<?php echo $id; ?>">➕</a>
        <a href="script.php?decrease=<?php echo $id; ?>">➖</a>
        <a href="script.php?remove=<?php echo $id; ?>">❌ Remove</a>

        <p><strong>Subtotal: <?php echo $subtotal; ?> RWF</strong></p>

    </div>

</div>

<?php } ?>

<hr>

<h3>Total: <?php echo $total; ?> RWF</h3>

<a href="checkout.php">💳 Checkout</a>

<?php } ?>