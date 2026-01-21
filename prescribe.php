<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor') {
    exit("Access Denied");
}

$patient_id = $_GET['id'];

$patient = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM patients WHERE patient_id=$patient_id")
);

$reason = $patient['reason'];

/* Reason-based medicine suggestions */
$medicine_map = [
    "Fever / Infection" => ["Paracetamol", "Amoxicillin"],
    "Heart Condition" => ["Aspirin", "Atorvastatin"],
    "Accident / Trauma" => ["Ibuprofen", "Pain Reliever"],
    "Surgery" => ["Antibiotics", "Vitamin C"],
    "Respiratory Problems" => ["Cough Syrup", "Salbutamol"]
];

$allowed_meds = $medicine_map[$reason] ?? [];

if (isset($_POST['add'])) {
    $supply = $_POST['supply'];
    $dosage = $_POST['dosage'];
    $date = $_POST['date'];

    $stock = mysqli_fetch_assoc(
        mysqli_query($conn,"SELECT quantity FROM supplies WHERE supply_id=$supply")
    );

    if ($stock['quantity'] <= 0) {
        echo "<script>alert('Medicine is out of stock!');</script>";
        exit();
    }

    mysqli_query($conn,
    "INSERT INTO patient_supplies (patient_id, supply_id, dosage, prescription_date)
     VALUES ($patient_id, $supply, '$dosage', '$date')"
    );

    mysqli_query($conn,
    "UPDATE supplies SET quantity = quantity - 1 WHERE supply_id=$supply");

    header("Location: view_patient.php?id=$patient_id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Prescribe Medicine</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

<h2><i class="fa-solid fa-pills"></i> Prescribe Medicine</h2>

<p><b>Patient:</b> <?= $patient['patient_name'] ?></p>
<p><b>Condition:</b> <?= $reason ?></p>

<?php if (empty($allowed_meds)): ?>
    <p style="color:red;">No recommended medicines for this condition.</p>
<?php endif; ?>

<form method="post">

<label><i class="fa-solid fa-capsules"></i> Select Medicine</label>
<select name="supply" required>
<?php
$meds = mysqli_query($conn,"SELECT * FROM supplies");
while($m = mysqli_fetch_assoc($meds)){
    if (in_array($m['supply_name'], $allowed_meds)) {
        echo "<option value='{$m['supply_id']}'>
                {$m['supply_name']} (Stock: {$m['quantity']})
              </option>";
    }
}
?>
</select>

<label><i class="fa-solid fa-syringe"></i> Dosage</label>
<input name="dosage" placeholder="e.g. 500mg twice a day" required>

<label><i class="fa-solid fa-calendar"></i> Prescription Date</label>
<input type="date" name="date" required>

<button name="add">
    <i class="fa-solid fa-plus"></i> Add Prescription
</button>

</form>

</div>

</body>
</html>
