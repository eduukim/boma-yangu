<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch all rent payments joined with Property and Tenant names
// Using LEFT JOIN ensures the page loads even if some data is missing
$query = "SELECT r.*, p.title as property_name, u.full_name as tenant_name 
          FROM rent_collections r
          LEFT JOIN properties p ON r.property_id = p.id
          LEFT JOIN users u ON r.tenant_id = u.id
          ORDER BY r.payment_date DESC";
          
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Collection | Boma Yangu</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body style="margin:0;">

    <div class="sidebar">
        <h2> Estate Admin</
        </h2>
        <ul>
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            
            <div class="sidebar-label">MANAGEMENT</div>
            <li><a href="manage_users.php">👥 All Users</a></li>
            <li><a href="caretakers.php">👔 Caretakers</a></li>
            <li><a href="tenants.php">🏠 Tenants</a></li>
            
            <div class="sidebar-label">PROPERTIES</div>
            <li><a href="properties.php">📍 View Locations</a></li>
            <li><a href="post_property.php">➕ Post Property</a></li>
            
            <div class="sidebar-label">REPORTS</div>
            <li><a href="rent_collection.php" class="active">💰 Rent Collection</a></li>
            <li><a href="damage_reports.php">🛠️ Damage Reports</a></li>
            
            <hr style="opacity: 0.1; margin: 20px 0;">
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header-flex">
            <h1>Rent Collection Reports</h1>
            <p>Total Records: <strong><?php echo mysqli_num_rows($result); ?></strong></p>
        </div>
        <p style="opacity:0.7; margin-bottom: 30px;">View all payments collected and net remittances to your account.</p>

        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Property</th>
                        <th>Tenant</th>
                        <th>Gross (KSh)</th>
                        <th>Damages (KSh)</th>
                        <th>Net Remittance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($row['payment_date'])); ?></td>
                            <td><?php echo $row['property_name'] ?? '<span style="color:red;">Deleted Property</span>'; ?></td>
                            <td><?php echo $row['tenant_name'] ?? '<span style="color:red;">Deleted User</span>'; ?></td>
                            <td><?php echo number_format($row['gross_amount']); ?></td>
                            <td style="color: #ff5252;">-<?php echo number_format($row['damage_deductions']); ?></td>
                            <td style="font-weight:bold; color:#4caf50;">KSh <?php echo number_format($row['net_remittance']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center; padding: 40px; opacity: 0.5;">No rent records found. Log in as a caretaker to collect rent.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>