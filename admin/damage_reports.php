<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch only records where damages were recorded
$query = "SELECT r.*, p.title as property_name, u.full_name as caretaker_name 
          FROM rent_collections r
          JOIN properties p ON r.property_id = p.id
          JOIN users u ON r.caretaker_id = u.id
          WHERE r.damage_deductions > 0
          ORDER BY r.payment_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Damage Reports | Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body style="margin:0;">
    <div class="sidebar">
        <h2>Estate Admin</h2>
        <ul>
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <div class="sidebar-label">REPORTS</div>
            <li><a href="rent_collection.php">💰 Rent Collection</a></li>
            <li><a href="damage_reports.php" class="active">🛠️ Damage Reports</a></li>
            <hr style="opacity: 0.1; margin: 20px 0;">
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>🛠️ Estate Damage Reports</h1>
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Property</th>
                        <th>Caretaker</th>
                        <th style="color: #ff5252;">Deduction Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($row['payment_date'])); ?></td>
                            <td><?php echo $row['property_name']; ?></td>
                            <td><?php echo $row['caretaker_name']; ?></td>
                            <td style="font-weight:bold; color:#ff5252;">KSh <?php echo number_format($row['damage_deductions']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center; opacity:0.5;">No damage reports found. Everything is intact!</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>