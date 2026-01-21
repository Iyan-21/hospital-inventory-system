<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'nurse') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

/* Get nurse user info */
$nurse = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM users WHERE username='$username'")
);

$nurse_id = $nurse['user_id'];

/* Get assigned patients */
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
    <title>Nurse Dashboard</title>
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

<div class="welcome-card">
    <h1>Welcome Nurse <?= $nurse['first_name'] ?> 👩‍⚕️</h1>
    <p>Assigned Patients</p>
</div>

<div class="table-container">
<table>
<tr>
    <th>Name</th>
    <th>Reason</th>
    <th>Status</th>
    <th>Department</th>
    <th>Action</th>
</tr>

<?php while($p = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $p['patient_name'] ?></td>
    <td><?= $p['reason'] ?></td>
    <td><?= $p['admitted_status'] ?></td>
    <td><?= $p['department_name'] ?></td>
    <td>
        <a href="view_patient.php?id=<?= $p['patient_id'] ?>">View</a>
    </td>
</tr>
<?php endwhile; ?>

</table>
</div>

</div>
</body>
</html>
