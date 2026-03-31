<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$query = "SELECT * FROM properties ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Properties | Boma Yangu</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body style="margin:0;">

    <div class="sidebar">
        <h2>Estate Admin</h2>
        <ul>
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <div class="sidebar-label">PROPERTIES</div>
            <li><a href="properties.php" class="active">📍 View & Manage</a></li>
            <li><a href="post_property.php">➕ Post Property</a></li>
            <hr style="opacity: 0.1; margin: 20px 0;">
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Manage Properties</h1>

        <?php if(isset($_SESSION['message'])): ?>
            <div class="success-msg"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>

        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Location</th>
                        <th>Rent</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><img src="../assets/property_images/<?php echo $row['image']; ?>" width="50" style="border-radius:5px;"></td>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['location']; ?></td>
                        <td>KSh <?php echo number_format($row['rent_amount']); ?></td>
                        <td><span class="badge <?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
                        <td>
                            <a href="delete_property.php?id=<?php echo $row['id']; ?>" 
                               class="delete-btn" 
                               onclick="return confirm('Are you sure you want to delete this property? This cannot be undone.');">
                               🗑️ Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>