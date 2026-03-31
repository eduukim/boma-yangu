<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch ONLY Caretakers
$query = "SELECT * FROM users WHERE role='caretaker' ORDER BY full_name ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Caretakers | Boma Yangu</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body style="margin:0;">

    <div class="sidebar">
        <h2>Estate Admin</h2>
        <ul>
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <div class="sidebar-label">MANAGEMENT</div>
            <li><a href="manage_users.php">👥 All Users</a></li>
            <li><a href="caretakers.php" class="active">👔 Caretakers</a></li>
            <li><a href="tenants.php">🏠 Tenants</a></li>
            <hr style="opacity: 0.1; margin: 20px 0;">
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Caretaker Management</h1>
        <p style="opacity:0.7;">View and oversee your estate staff members.</p>

        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><strong><?php echo $row['full_name']; ?></strong></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['phone_number'] ?? 'Not Provided'; ?></td>
                            <td><span class="badge caretaker">Active Staff</span></td>
                            <td>
                                <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="delete-btn">Remove Staff</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; opacity:0.5;">No caretakers registered yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>