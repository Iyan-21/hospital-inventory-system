<?php
include 'config/db.php';

if (isset($_POST['save'])) {
    mysqli_query($conn,
        "INSERT INTO patients
        (department_id, patient_name, age, reason, admitted_status, admitted_in, admitted_out, physician, nurse_id)
        VALUES (
        '{$_POST['department']}',
        '{$_POST['patient_name']}',
        '{$_POST['age']}',
        '{$_POST['reason']}',
        '{$_POST['admitted_status']}',
        '{$_POST['admitted_in']}',
        '{$_POST['admitted_out']}',
        '{$_POST['physician']}',
        '{$_POST['nurse']}'
        )"
    );

    header("Location: patients.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Patient</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


</head>
<body>

<div class="sidebar">
    <h3>Hospital System</h3>
    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="patient_users.php"><i class="fas fa-users"></i> Patient Users</a>
    <a href="patients.php">Hospital Patients</a>
    <a href="add_patient.php">Add Patient</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>



</div>


<div class="main">
<div class="container">
    <h2>Add Patient</h2>

    <form name="form" method="post" onsubmit="return validateForm()">

        <label>Patient Name</label>
        <input name="patient_name" required>

        <label>Age</label>
        <input name="age" type="number" required>

        <label>Reason for Hospitalization</label>
        <select name="reason" required>
            <option value="">-- Select Reason --</option>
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
            <option value="">-- Select Physician --</option>
            <option value="Dr. John Smith">Dr. John Smith</option>
            <option value="Dr. Maria Santos">Dr. Maria Santos</option>
            <option value="Dr. James Carter">Dr. James Carter</option>
            <option value="Dr. Anne Rodriguez">Dr. Anne Rodriguez</option>
            <option value="Dr. Michael Brown">Dr. Michael Brown</option>
            <option value="Dr. Sophia Lee">Dr. Sophia Lee</option>
            <option value="Dr. Daniel Wilson">Dr. Daniel Wilson</option>
            <option value="Dr. Patricia Gomez">Dr. Patricia Gomez</option>
            <option value="Dr. Robert Johnson">Dr. Robert Johnson</option>
            <option value="Dr. Emily Clark">Dr. Emily Clark</option>
        </select>

        <label>Admitted Status</label>
        <select name="admitted_status">
            <option value="Not Admitted">Not Admitted</option>
            <option value="Admitted">Admitted</option>
        </select>

        <label>Admitted In</label>
        <input type="datetime-local" name="admitted_in">

        <label>Admitted Out</label>
        <input type="datetime-local" name="admitted_out">

        <label>Assign Nurse</label>
        <select name="nurse" required>
            <?php
            $nurses = mysqli_query($conn,"SELECT * FROM nurses");
            while($n = mysqli_fetch_assoc($nurses)){
                echo "<option value='{$n['nurse_id']}'>{$n['nurse_name']}</option>";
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
</div>
</div>

<!-- FORM VALIDATION -->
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
<script>
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");
}
</script>

</body>
</html>
