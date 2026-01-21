<?php
session_start();
include 'config/db.php';

$error = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn,
        "SELECT * FROM users
         WHERE username='$username' AND password='$password'"
    );

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        // Save session data
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirect based on role
        if ($user['role'] == 'doctor') {
            header("Location: dashboard.php");
        }
        elseif ($user['role'] == 'nurse') {
            header("Location: nurse_dashboard.php");
        }
        else {
            header("Location: patient_dashboard.php");
        }

        exit();

    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<div class="container">
    <h2>Login</h2>

    <?php if ($error) echo "<p style='color:red'>$error</p>"; ?>

    <form method="post">
        <input name="username" placeholder="Username" required>
        <input name="password" type="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>

    <p style="text-align:center;">
        Don't have an account? <a href="signup.php">Sign up</a>
    </p>
</div>

</body>
</html>
