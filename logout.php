<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Logged Out</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <!-- Auto redirect after 3 seconds -->
    <meta http-equiv="refresh" content="3;url=login.php">
</head>
<body>

<div class="container" style="text-align:center;">
    <h2>You have been logged out</h2>
    <p>Thank you for using the Hospital Patient Inventory System.</p>
    <p>You will be redirected to the login page shortly...</p>

    <a href="login.php">
        <button>Go to Login Now</button>
    </a>
</div>
<script>
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");
}
</script>

</body>
</html>
