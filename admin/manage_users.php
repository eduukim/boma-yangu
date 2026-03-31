<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch all users except the current logged-in admin
$query = "SELECT * FROM users ORDER BY role ASC, full_name ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | Boma Yangu</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body style="margin:0;">

    <div class="sidebar">
        <h2>Estate Admin</h2>
        <ul>
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <div class="sidebar-label">MANAGEMENT</div>
            <li><a href="manage_users.php" class="active">👥 All Users</a></li>
            <li><a href="caretakers.php">👔 Caretakers</a></li>
            <li><a href="tenants.php">🏠 Tenants</a></li>
            <hr style="opacity: 0.1; margin: 20px 0;">
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>User Management</h1>

        <?php if(isset($_SESSION['message'])): ?>
            <div class="success-msg"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="error-msg"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Joined On</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><strong><?php echo $row['full_name']; ?></strong></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['phone_number'] ?? 'N/A'; ?></td>
                        <td>
                            <span class="badge <?php echo $row['role']; ?>" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);">
                                <?php echo ucfirst($row['role']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        <td>
                            <?php if($row['id'] != $_SESSION['user_id']): ?>
                                <a href="delete_user.php?id=<?php echo $row['id']; ?>" 
                                   class="delete-btn" 
                                   onclick="return confirm('Remove this user? This will stop them from logging in.');">
                                   🗑️ Remove
                                </a>
                            <?php else: ?>
                                <small style="opacity:0.5;">(You)</small>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>