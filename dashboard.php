<?php
session_start();
include 'config/db.php';

// Doctor-only access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor') {
    header("Location: login.php");
    exit();
}

// Dashboard statistics
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM patients"))['total'];
$admitted = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as admitted FROM patients WHERE admitted_status='Admitted'"))['admitted'];
$not = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as notad FROM patients WHERE admitted_status='Not Admitted'"))['notad'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="sidebar">
    <h3>Doctor Panel</h3>
    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="patients.php"><i class="fas fa-user-injured"></i> Patients</a>
    <a href="patient_users.php"><i class="fas fa-users"></i> Patient Users</a>
    <a href="inventory.php">Inventory</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>

</div>

<div class="main">

    <!-- Dark Mode Button -->
    <button onclick="toggleDarkMode()" style="width:200px;margin-bottom:20px;">
        🌙 Toggle Dark Mode
    </button>

    <!-- Welcome Card -->
    <div class="welcome-card">
        <h1>Welcome, Dr. <?= $_SESSION['username'] ?> 👨‍⚕️</h1>
        <p>Hospital Management Overview</p>
    </div>

    <!-- Dashboard Stats -->
    <div class="dashboard-cards">
        <div class="card">
            <h3>Total Patients</h3>
            <h2><?= $total ?></h2>
        </div>

        <div class="card">
            <h3>Admitted</h3>
            <h2><?= $admitted ?></h2>
        </div>

        <div class="card">
            <h3>Not Admitted</h3>
            <h2><?= $not ?></h2>
        </div>
    </div>

    <!-- Chart -->
    <div class="card" style="width:100%; max-width:600px; margin-top:30px;">
        <h3>Admission Status Chart</h3>
        <canvas id="statusChart"></canvas>
    </div>

</div>

<!-- Scripts -->
<script>
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");
}
</script>

<script>
const ctx = document.getElementById('statusChart').getContext('2d');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Admitted', 'Not Admitted'],
        datasets: [{
            label: 'Patients',
            data: [<?= $admitted ?>, <?= $not ?>],
            backgroundColor: ['#2b7cff', '#ff6b6b']
        }]
    },
    options: {
        responsive: true
    }
});
</script>

</body>
</html>
