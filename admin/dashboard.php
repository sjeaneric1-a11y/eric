<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<h2>Welcome Dashboard</h2>

<p>Hello <?php echo $_SESSION['user']; ?></p>

<a href="index.php">Go to Shop</a>