<?php
session_start();
session_unset();
session_destroy();
?>

<script>
    // force redirect no back
    window.location.href = "login.php";
</script>