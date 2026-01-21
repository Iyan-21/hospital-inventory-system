<?php
session_start();
include 'config/db.php';

/* Doctor only */
if (!isset($_SESSION['role']) || $_SESSION['role'] != "doctor") {
    header("Location: login.php");
    exit();
}

/* Get all patient users */
$result = mysqli_query($conn, "SELECT * FROM users WHERE role='patient'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Users</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<div class="sidebar">
    <h3>Doctor Panel</h3>
    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="patients.php"><i class="fas fa-user-injured"></i>My Patients</a>
    <a href="inventory.php">Inventory</a>
    <a href="patients.php">Hospital Patients</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main">
    <h2>Registered Patient Accounts</h2>

    <div class="table-container">
    <table>
        <tr>
            <th>Name</th>
            <th>Age</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while($u = mysqli_fetch_assoc($result)): ?>

        <?php
        /* Check if already added to hospital records */
        $check = mysqli_query($conn,
            "SELECT * FROM patients
             WHERE patient_name = '{$u['first_name']} {$u['last_name']}'"
        );
        $alreadyAdded = mysqli_num_rows($check) > 0;
        ?>

        <tr>
            <td><?= $u['first_name']." ".$u['last_name'] ?></td>
            <td><?= $u['age'] ?></td>

            <td>
                <?= $alreadyAdded
                    ? "<span style='color:green;font-weight:bold'>Added</span>"
                    : "<span style='color:red;font-weight:bold'>Not Added</span>" ?>
            </td>

            <td>
                <?php if (!$alreadyAdded): ?>
                    <a href="add_patient_from_user.php?user_id=<?= $u['user_id'] ?>">
                        Add to Hospital
                    </a>
                <?php else: ?>
                    <span style="color:gray;">Already in system</span>
                <?php endif; ?>
            </td>
        </tr>

        <?php endwhile; ?>
    </table>
    </div>
</div>

</body>
</html>
