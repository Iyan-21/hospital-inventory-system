<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor') {
    exit("Access Denied");
}

$patient_id = $_GET['id'];

$result = mysqli_query($conn,
"SELECT s.supply_name, ps.dosage, ps.prescription_date
 FROM patient_supplies ps
 JOIN supplies s ON ps.supply_id = s.supply_id
 WHERE ps.patient_id = $patient_id
 ORDER BY ps.prescription_date DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Medical History</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<div class="container">
<h2>Medical History</h2>

<table>
<tr>
    <th>Medicine</th>
    <th>Dosage</th>
    <th>Date</th>
</tr>

<?php while($m = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $m['supply_name'] ?></td>
    <td><?= $m['dosage'] ?></td>
    <td><?= $m['prescription_date'] ?></td>
</tr>
<?php endwhile; ?>

</table>

</div>
</body>
</html>
