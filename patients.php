<?php
session_start();
include 'config/db.php';

/* Only Doctor and Nurse */
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['doctor','nurse'])) {
    header("Location: login.php");
    exit();
}

$search = $_GET['search'] ?? '';

/* Doctor sees all patients */
if ($_SESSION['role'] == 'doctor') {

    $result = mysqli_query($conn,
    "SELECT p.*, d.department_name,
            u.first_name, u.last_name
     FROM patients p
     JOIN departments d ON p.department_id = d.department_id
     LEFT JOIN users u ON p.nurse_id = u.user_id
     WHERE p.patient_name LIKE '%$search%'"
    );

} else {

    /* Nurse sees only assigned patients */
    $nurse_id = $_SESSION['user_id'];

    $result = mysqli_query($conn,
    "SELECT p.*, d.department_name,
            u.first_name, u.last_name
     FROM patients p
     JOIN departments d ON p.department_id = d.department_id
     LEFT JOIN users u ON p.nurse_id = u.user_id
     WHERE p.nurse_id = $nurse_id
     AND p.patient_name LIKE '%$search%'"
    );
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patients</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="sidebar">
    <h3><?= $_SESSION['role'] == 'doctor' ? 'Doctor' : 'Nurse' ?> Panel</h3>

    <?php if ($_SESSION['role'] == 'doctor'): ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="patient_users.php">Patient Users</a>
    <?php else: ?>
        <a href="nurse_dashboard.php">Dashboard</a>
    <?php endif; ?>
    <a href="inventory.php">Inventory</a>
    <a href="patients.php">Hospital Patients</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

<div class="page-header">
    <h2>Patient List</h2>

    <form method="get" class="search-box">
        <input type="text" name="search" placeholder="Search patient..." value="<?= $search ?>">
        <button>Search</button>
    </form>
</div>

<?php if ($_SESSION['role'] == 'doctor'): ?>
    <a href="patient_users.php">
        <button class="add-btn">+ Add Patient</button>
    </a>
<?php endif; ?>

<div class="table-container">
<table>
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Reason</th>
        <th>Physician</th>
        <th>Status</th>
        <th>Nurse</th>
        <th>Department</th>
        <th>Action</th>
    </tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $row['patient_name'] ?></td>
    <td><?= $row['age'] ?></td>
    <td><?= $row['reason'] ?></td>
    <td><?= $row['physician'] ?></td>

    <td>
        <span class="badge <?= $row['admitted_status']=="Admitted" ? "badge-admitted" : "badge-not" ?>">
            <?= $row['admitted_status'] ?>
        </span>
    </td>

    <td>
        <?= $row['first_name'] ? $row['first_name']." ".$row['last_name'] : "Not Assigned" ?>
    </td>

    <td><?= $row['department_name'] ?></td>

    <td>
        <a class="btn-view" href="view_patient.php?id=<?= $row['patient_id'] ?>">View</a>

        <?php if ($_SESSION['role'] == 'doctor'): ?>
            | <a href="edit_patient.php?id=<?= $row['patient_id'] ?>">Edit</a>
            | <a href="delete_patient.php?id=<?= $row['patient_id'] ?>">Delete</a>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>

</table>
</div>

</div>

</body>
</html>
