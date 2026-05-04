<?php
session_start();
include "config/db.php";

$error = "";

if(isset($_POST['login'])){

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT * FROM userss 
            WHERE name='$username' 
            AND password='$password'
            LIMIT 1";

    $result = mysqli_query($conn, $sql);

    if(!$result){
        die("DB ERROR: " . mysqli_error($conn));
    }

    if(mysqli_num_rows($result) == 1){

        $_SESSION['user'] = $username;
        header("Location: index.php");
        exit();

    } else {
        $error = "❌ Wrong username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Food Shop</title>

<style>
body{
    margin:0;
    font-family:Arial;

    /* 🍔 FOOD BACKGROUND */
    background-image: url('https://images.unsplash.com/photo-1490645935967-10de6ba17061');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* DARK OVERLAY */
body::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.5);
}

/* LOGIN BOX */
.container{
    position:relative;
    z-index:1;
    background:white;
    padding:30px;
    border-radius:15px;
    width:320px;
    text-align:center;
    box-shadow:0px 0px 15px rgba(0,0,0,0.3);
}

.container img{
    width:100%;
    border-radius:10px;
    margin-bottom:15px;
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    padding:10px;
    background:#ff5e62;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#ff3b3f;
}

.error{
    color:red;
    margin-bottom:10px;
}
</style>

</head>

<body>

<div class="container">

    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836" alt="Food">

    <h2>🍔 Food Shop Login</h2>

    <?php if($error) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter username" required>
        <input type="password" name="password" placeholder="Enter password" required>
        <button name="login">Login</button>
    </form>

</div>

</body>
</html>