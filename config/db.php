
<?php
$conn = mysqli_connect("localhost","root","","foodshop");

if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>