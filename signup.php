<?php
include 'config/db.php';

$error = "";

if (isset($_POST['signup'])) {

    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $age = $_POST['age'];
    $role = $_POST['role'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if username already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

    if (mysqli_num_rows($check) > 0) {
        $error = "Username already exists. Please choose another.";
    } else {

        mysqli_query($conn,"INSERT INTO users
        (first_name, last_name, age, role, username, password)
        VALUES
        ('$first','$last','$age','$role','$username','$password')");

        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<div class="container">
<h2>Create Account</h2>

<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>

<form method="post">

    <label>First Name</label>
    <input name="first_name" required>

    <label>Last Name</label>
    <input name="last_name" required>

    <label>Age</label>
    <input type="number" name="age" required>

    <label>Account Type</label>
    <select name="role" required>
        <option value="patient">Patient</option>
        <option value="doctor">Doctor</option>
        <option value="nurse">Nurse</option>
    </select>

    <label>Username</label>
    <input name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button name="signup">Create Account</button>

</form>

<p style="text-align:center;margin-top:10px;">
    Already have an account? <a href="login.php">Login</a>
</p>

</div>

</body>
</html>
