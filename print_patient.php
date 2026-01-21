<?php
include 'config/db.php';

$id = $_GET['id'];

$p = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT p.*, d.department_name, n.nurse_name
 FROM patients p
 JOIN departments d ON p.department_id = d.department_id
 JOIN nurses n ON p.nurse_id = n.nurse_id
 WHERE patient_id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Print Patient</title>
<style>
body { font-family: Arial; }
</style>
</head>
<body onload="window.print()">

<h2>Hospital Patient Record</h2>
<hr>

<p><b>Name:</b> <?= $p['patient_name'] ?></p>
<p><b>Age:</b> <?= $p['age'] ?></p>
<p><b>Reason:</b> <?= $p['reason'] ?></p>
<p><b>Physician:</b> <?= $p['physician'] ?></p>
<p><b>Status:</b> <?= $p['admitted_status'] ?></p>
<p><b>Admitted In:</b> <?= $p['admitted_in'] ?></p>
<p><b>Admitted Out:</b> <?= $p['admitted_out'] ?></p>
<p><b>Nurse:</b> <?= $p['nurse_name'] ?></p>
<p><b>Department:</b> <?= $p['department_name'] ?></p>
<script>
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");
}
</script>

</body>
</html>
