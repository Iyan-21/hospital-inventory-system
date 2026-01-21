<?php
session_start();
include 'config/db.php';

/* Patient-only access */
if (!isset($_SESSION['role']) || $_SESSION['role'] != "patient") {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* Get user info */
$user = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM users WHERE user_id=$user_id")
);

/* Get patient record */
$patient = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT p.*, d.department_name
 FROM patients p
 JOIN departments d ON p.department_id = d.department_id
 WHERE p.user_id = $user_id"
));
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Medical Info</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="sidebar">
    <h3>Patient Panel</h3>
    <a href="patient_dashboard.php">My Info</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

<div class="welcome-card">
    <h1>Welcome, <?= $user['first_name'] ?> 👋</h1>
    <p>Your medical information</p>
</div>

<?php if ($patient): ?>

<div class="container">

    <p><b>Doctor:</b> <?= $patient['physician'] ?></p>
    <p><b>Department:</b> <?= $patient['department_name'] ?></p>
    <p><b>Status:</b> <?= $patient['admitted_status'] ?></p>

    <h3>Prescribed Medicines</h3>

    <?php
    $meds = mysqli_query($conn,
    "SELECT s.supply_name, ps.dosage, ps.prescription_date
     FROM patient_supplies ps
     JOIN supplies s ON ps.supply_id = s.supply_id
     WHERE ps.patient_id = {$patient['patient_id']}"
    );

    if (mysqli_num_rows($meds) == 0) {
        echo "<p><i>No notes yet from your doctor.</i></p>";
    } else {
        echo "<ul>";
        while($m = mysqli_fetch_assoc($meds)){
            echo "<li>
                    {$m['supply_name']} – {$m['dosage']}
                    <br><small>{$m['prescription_date']}</small>
                  </li>";
        }
        echo "</ul>";
    }
    ?>

</div>

<?php else: ?>

<p>No hospital record found yet. Please wait for your doctor to add your profile.</p>

<?php endif; ?>

</div>

</body>
</html>
