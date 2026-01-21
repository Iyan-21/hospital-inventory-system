<?php
session_start();
include 'config/db.php';

// Nurse-only access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'nurse') {
    header("Location: login.php");
    exit();
}

// Get nurse ID
$nurse_username = $_SESSION['username'];

$nurse = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM nurses WHERE nurse_name LIKE '%$nurse_username%'")
);

// If nurse record not found
if (!$nurse) {
    exit("Nurse record not found in database.");
}

$nurse_id = $nurse['nurse_id'];

// Get assigned patients
$result = mysqli_query($conn,
"SELECT p.*, d.department_name
 FROM patients p
 JOIN departments d ON p.department_id = d.department_id
 WHERE p.nurse_id = $nurse_id"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Patients</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<div class="sidebar">
    <h3>Nurse Panel</h3>
    <a href="nurse_dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="patients.php"><i class="fas fa-user-injured"></i>My Patients</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main">

<h2>My Assigned Patients</h2>

<table>
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Department</th>
        <th>Physician</th>
        <th>Status</th>
    </tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $row['patient_name'] ?></td>
    <td><?= $row['age'] ?></td>
    <td><?= $row['department_name'] ?></td>
    <td><?= $row['physician'] ?></td>
    <td><?= $row['admitted_status'] ?></td>
</tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>
