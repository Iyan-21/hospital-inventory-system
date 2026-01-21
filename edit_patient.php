<?php
session_start();
include 'config/db.php';

/* Doctor only */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor') {
    exit("Access Denied");
}

/* Get patient */
$id = $_GET['id'];

$p = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM patients WHERE patient_id=$id")
);

/* Update patient */
if (isset($_POST['update'])) {

    mysqli_query($conn,"
        UPDATE patients SET
        patient_name = '{$_POST['patient_name']}',
        age = '{$_POST['age']}',
        reason = '{$_POST['reason']}',
        physician = '{$_POST['physician']}',
        admitted_status = '{$_POST['admitted_status']}',
        admitted_in = '{$_POST['admitted_in']}',
        admitted_out = '{$_POST['admitted_out']}',
        nurse_id = '{$_POST['nurse']}',
        department_id = '{$_POST['department']}',
        doctor_notes = '{$_POST['doctor_notes']}'
        WHERE patient_id = $id
    ");

    header("Location: patients.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Patient</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<div class="sidebar">
    <h3>Doctor Panel</h3>
    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="patients.php"><i class="fas fa-user-injured"></i> Patients</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main">
<div class="container">

<h2>Edit Patient</h2>

<form name="form" method="post" onsubmit="return validateForm()">

<label>Patient Name</label>
<input name="patient_name" value="<?= $p['patient_name'] ?>" required>

<label>Age</label>
<input name="age" type="number" value="<?= $p['age'] ?>" required>

<label>Reason for Hospitalization</label>
<select name="reason" required>
<?php
$reasons = [
    "Fever / Infection",
    "Respiratory Problems",
    "Heart Condition",
    "Accident / Trauma",
    "Surgery",
    "Diabetes Complications",
    "Pregnancy / Childbirth",
    "Stroke",
    "Kidney Problems",
    "Gastrointestinal Issues",
    "High Blood Pressure",
    "Mental Health",
    "Cancer Treatment",
    "Other"
];

foreach ($reasons as $r) {
    $selected = ($p['reason'] == $r) ? "selected" : "";
    echo "<option value='$r' $selected>$r</option>";
}
?>
</select>

<label>Physician</label>
<select name="physician" required>
<?php
$doctors = [
    "Dr. John Smith",
    "Dr. Maria Santos",
    "Dr. James Carter",
    "Dr. Anne Rodriguez",
    "Dr. Michael Brown",
    "Dr. Sophia Lee",
    "Dr. Daniel Wilson",
    "Dr. Patricia Gomez",
    "Dr. Robert Johnson",
    "Dr. Emily Clark"
];

foreach ($doctors as $d) {
    $selected = ($p['physician'] == $d) ? "selected" : "";
    echo "<option value='$d' $selected>$d</option>";
}
?>
</select>

<label>Admitted Status</label>
<select name="admitted_status">
    <option value="Admitted" <?= $p['admitted_status']=="Admitted"?"selected":"" ?>>Admitted</option>
    <option value="Not Admitted" <?= $p['admitted_status']=="Not Admitted"?"selected":"" ?>>Not Admitted</option>
</select>

<label>Admitted In</label>
<input type="datetime-local" name="admitted_in" value="<?= $p['admitted_in'] ?>">

<label>Admitted Out</label>
<input type="datetime-local" name="admitted_out" value="<?= $p['admitted_out'] ?>">

<label>Assign Nurse</label>
<select name="nurse" required>
<?php
$nurses = mysqli_query($conn,"SELECT * FROM users WHERE role='nurse'");
while($n = mysqli_fetch_assoc($nurses)){
    $selected = ($p['nurse_id'] == $n['user_id']) ? "selected" : "";
    echo "<option value='{$n['user_id']}' $selected>{$n['first_name']} {$n['last_name']}</option>";
}
?>
</select>

<label>Department</label>
<select name="department" required>
<?php
$deps = mysqli_query($conn,"SELECT * FROM departments");
while($d = mysqli_fetch_assoc($deps)){
    $selected = ($p['department_id'] == $d['department_id']) ? "selected" : "";
    echo "<option value='{$d['department_id']}' $selected>{$d['department_name']}</option>";
}
?>
</select>

<label>Doctor Notes</label>
<textarea name="doctor_notes" rows="5"><?= $p['doctor_notes'] ?></textarea>

<button name="update">Update Patient</button>

</form>
</div>
</div>

<script>
function validateForm() {
    let name = document.forms["form"]["patient_name"].value;
    let age = document.forms["form"]["age"].value;

    if (name === "") {
        alert("Patient name is required");
        return false;
    }

    if (age === "" || age <= 0) {
        alert("Please enter a valid age");
        return false;
    }

    return true;
}
</script>

</body>
</html>
