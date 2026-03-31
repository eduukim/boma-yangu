<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("Location: ../login.php"); exit(); }

// Database Queries
$props = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM properties"));
$tenants = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='tenant'"));
$caretakers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='caretaker'"));
$damages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(damage_deductions) as total FROM rent_collections"));
$property_list = mysqli_query($conn, "SELECT * FROM properties ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Landlord Overview | Boma Yangu</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body style="margin:0;">

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1>Landlord Overview</h1>
            <p>Welcome back, <strong><?php echo $_SESSION['user_name']; ?></strong></p>
        </div>

        <div class="stats-row">
            <div class="stat-card">
                <h3>Total Properties</h3>
                <p><?php echo $props['total']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Caretakers</h3>
                <p><?php echo $caretakers['total']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Active Tenants</h3>
                <p><?php echo $tenants['total']; ?></p>
            </div>
            <div class="stat-card" style="border-top: 4px solid #ff5252;">
                <h3 style="color: #ff8a80;">Damage Loss</h3>
                <p>KSh <?php echo number_format($damages['total'] ?? 0); ?></p>
            </div>
        </div>

        <div class="table-container">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2 style="color: #4caf50; font-size: 1.1rem;">Property Locations & Status</h2>
                <a href="properties.php" style="color: #4caf50; text-decoration: none; font-size: 0.8rem; font-weight: 600;">View All</a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Property Title</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Rent (KSh)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($property_list)): ?>
                    <tr>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['category']; ?></td>
                        <td>📍 <?php echo $row['location']; ?></td>
                        <td><?php echo number_format($row['rent_amount']); ?></td>
                        <td><span class="badge <?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
                    </tr>
                    <?php endwhile; if(mysqli_num_rows($property_list) == 0) echo "<tr><td colspan='5' style='text-align:center; padding:50px; opacity:0.5;'>No properties found.</td></tr>"; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>