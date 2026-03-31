<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'caretaker') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Caretaker Dashboard | Boma Yangu</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="dashboard-body">
    <div class="sidebar">
        <h2>Caretaker</h2>
        <ul>
            <li><a href="dashboard.php" class="active">Collect Rent</a></li>
            <li><a href="damage_logs.php">Log Damages</a></li>
            <li><a href="remit_payment.php">Remit to Landlord</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Manage Rent Collection</h1>
        <p>Select a house to record payment and note any deductions for damages.</p>
        </div>
</body>
</html>