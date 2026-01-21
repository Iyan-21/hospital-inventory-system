<?php
session_start();
include 'config/db.php';

if ($_SESSION['role'] != 'doctor') {
    exit("Access Denied");
}

$id = $_GET['id'];
$patient = $_GET['patient'];

mysqli_query($conn,"DELETE FROM patient_supplies WHERE id=$id");

header("Location: view_patient.php?id=$patient");
?>
