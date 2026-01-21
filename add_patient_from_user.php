<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != "doctor") {
    header("Location: login.php");
    exit();
}

$user_id = $_GET['user_id'];

$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM users WHERE user_id=$user_id")
);

if (isset($_POST['save'])) {

    // Handle admitted_in properly
    $admitted_in = ($_POST['status'] == "Admitted")
        ? "'{$_POST['admitted_in']}'"
        : "NULL";

    mysqli_query($conn,"
        INSERT INTO patients
        (user_id, patient_name, age, reason, physician, admitted_status, admitted_in, nurse_id, department_id)
        VALUES
        (
            $user_id,
            '{$user['first_name']} {$user['last_name']}',
            '{$user['age']}',
            '{$_POST['reason']}',
            '{$_POST['physician']}',
            '{$_POST['status']}',
            $admitted_in,
            '{$_POST['nurse']}',
            '{$_POST['department']}'
        )
    ");

    header("Location: patient_users.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Hospital Record</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

<h2>Add Hospital Record for <?= $user['first_name'] ?></h2>

<form method="post">

<label>Reason</label>
<select name="reason" required>
    <option value="Fever / Infection">Fever / Infection</option>
    <option value="Respiratory Problems">Respiratory Problems</option>
    <option value="Heart Condition">Heart Condition</option>
    <option value="Accident / Trauma">Accident / Trauma</option>
    <option value="Surgery">Surgery</option>
    <option value="Diabetes Complications">Diabetes Complications</option>
    <option value="Pregnancy / Childbirth">Pregnancy / Childbirth</option>
    <option value="Stroke">Stroke</option>
    <option value="Kidney Problems">Kidney Problems</option>
    <option value="Gastrointestinal Issues">Gastrointestinal Issues</option>
    <option value="High Blood Pressure">High Blood Pressure</option>
    <option value="Mental Health">Mental Health</option>
    <option value="Cancer Treatment">Cancer Treatment</option>
    <option value="Other">Other</option>
</select>

<label>Physician</label>
<select name="physician" required>
<?php
$doctors = mysqli_query($conn,"SELECT * FROM users WHERE role='doctor'");
while($d = mysqli_fetch_assoc($doctors)){
    echo "<option value='{$d['first_name']} {$d['last_name']}'>
            Dr. {$d['first_name']} {$d['last_name']}
          </option>";
}
?>
</select>


<label>Admitted Status</label>
<select name="status" required>
    <option value="Admitted">Admitted</option>
    <option value="Not Admitted">Not Admitted</option>
</select>

<label>Admitted In</label>
<input type="datetime-local" name="admitted_in">

<label>Nurse</label>
<select name="nurse" required>
<?php
$nurses = mysqli_query($conn,"SELECT * FROM users WHERE role='nurse'");
while($n = mysqli_fetch_assoc($nurses)){
    echo "<option value='{$n['user_id']}'>{$n['first_name']} {$n['last_name']}</option>";
}
?>
</select>

<label>Department</label>
<select name="department" required>
<?php
$deps = mysqli_query($conn,"SELECT * FROM departments");
while($d = mysqli_fetch_assoc($deps)){
    echo "<option value='{$d['department_id']}'>{$d['department_name']}</option>";
}
?>
</select>

<button name="save">Save Patient</button>

</form>

<script>
const statusSelect = document.querySelector("select[name='status']");
const admittedInput = document.querySelector("input[name='admitted_in']");

function toggleAdmitted() {
    if (statusSelect.value === "Not Admitted") {
        admittedInput.value = "";
        admittedInput.disabled = true;
        admittedInput.removeAttribute("required");
    } else {
        admittedInput.disabled = false;
        admittedInput.setAttribute("required", "required");
    }
}

toggleAdmitted();
statusSelect.addEventListener("change", toggleAdmitted);
</script>

</div>

</body>
</html>
