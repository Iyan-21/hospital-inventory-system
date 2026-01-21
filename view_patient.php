<?php
session_start();
include 'config/db.php';

/* Only Doctor and Nurse can view */
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['doctor','nurse'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

/* Get patient info + department + nurse */
$p = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT p.*, d.department_name,
        u.first_name AS nurse_first,
        u.last_name AS nurse_last
 FROM patients p
 JOIN departments d ON p.department_id = d.department_id
 LEFT JOIN users u ON p.nurse_id = u.user_id
 WHERE p.patient_id = $id"
));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Profile</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<div class="sidebar">
    <h3><?= $_SESSION['role'] == 'doctor' ? 'Doctor' : 'Nurse' ?> Panel</h3>
    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="patients.php"><i class="fas fa-user-injured"></i> Patients</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>

</div>

<div class="main">

<div class="profile-card">

    <div class="profile-header">
        <h2><?= $p['patient_name'] ?></h2>
        <span class="badge <?= $p['admitted_status']=="Admitted" ? "badge-admitted" : "badge-not" ?>">
            <?= $p['admitted_status'] ?>
        </span>
    </div>

    <div class="profile-grid">

        <div class="info-box">
            <label>Age</label>
            <p><?= $p['age'] ?></p>
        </div>

        <div class="info-box">
            <label>Reason</label>
            <p><?= $p['reason'] ?></p>
        </div>

        <div class="info-box">
            <label>Physician</label>
            <p><?= $p['physician'] ?></p>
        </div>

        <div class="info-box">
            <label>Department</label>
            <p><?= $p['department_name'] ?></p>
        </div>

        <div class="info-box">
            <label>Nurse</label>
            <p>
                <?= $p['nurse_first']
                    ? $p['nurse_first']." ".$p['nurse_last']
                    : "Not Assigned" ?>
            </p>
        </div>

        <div class="info-box">
            <label>Admitted In</label>
            <p><?= $p['admitted_in'] ?: "N/A" ?></p>
        </div>

        <div class="info-box">
            <label>Admitted Out</label>
            <p><?= $p['admitted_out'] ?: "N/A" ?></p>
        </div>

    </div>

    <hr>
<hr>
<h3>📝 Doctor Notes</h3>
<p><?= $p['doctor_notes'] ?: "No notes yet." ?></p>

    <h3>💊 Prescribed Medicines</h3>

    <?php
    $meds = mysqli_query($conn,
    "SELECT s.supply_name
     FROM patient_supplies ps
     JOIN supplies s ON ps.supply_id = s.supply_id
     WHERE ps.patient_id = {$p['patient_id']}"
    );

    if (mysqli_num_rows($meds) == 0) {
        echo "<p class='empty'>No prescriptions yet.</p>";
    } else {
        echo "<ul class='medicine-list'>";
        while($m = mysqli_fetch_assoc($meds)){
            echo "<li>🟢 {$m['supply_name']}</li>";
        }
        echo "</ul>";
    }
    ?>

    <div class="action-buttons">
        <?php if ($_SESSION['role'] == 'doctor'): ?>
            <a href="prescribe.php?id=<?= $p['patient_id'] ?>" class="btn-primary">Prescribe Medicine</a>
        <?php endif; ?>

        <a href="print_patient.php?id=<?= $p['patient_id'] ?>" class="btn-secondary">Print Record</a>
    </div>

</div>

</div>

</body>
</html>
