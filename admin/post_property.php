<?php
session_start();
include('../config/db.php');

// Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['add_property_btn'])) {
    $landlord_id = $_SESSION['user_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $rent = mysqli_real_escape_string($conn, $_POST['rent']);

    // Image is no longer uploaded; we use a standard placeholder for all
    $image = "default.jpg"; 

    $query = "INSERT INTO properties (landlord_id, title, category, location, rent_amount, image, status) 
              VALUES ('$landlord_id', '$title', '$category', '$location', '$rent', '$image', 'Vacant')";

    if (mysqli_query($conn, $query)) {
        $success = "Property listed successfully!";
    } else {
        $error = "Database Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post Property | Boma Yangu</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body style="margin:0;">

    <div class="sidebar">
        <h2 style="letter-spacing: 1px;">BOMA <span style="color: #4caf50;">YANGU</span> ADMIN</h2>
        <ul>
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <div class="sidebar-label">PROPERTIES</div>
            <li><a href="properties.php">📍 View & Manage</a></li>
            <li><a href="post_property.php" class="active">➕ Post Property</a></li>
            <hr style="opacity: 0.1; margin: 20px 0;">
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Post New Property</h1>
        
        <div class="form-container-card">
            <?php if(isset($success)) echo "<div class='success-msg'>$success</div>"; ?>
            <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>

            <form action="post_property.php" method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Property Title</label>
                        <input type="text" name="title" placeholder="e.g. Lumino Hostels" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" class="custom-select">
                            <option value="Bedsitter">Bedsitter</option>
                            <option value="1 Bedroom">1 Bedroom</option>
                            <option value="Mansion">Mansion</option>
                            <option value="Apartment">Apartment</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Location (Area/Town)</label>
                        <input type="text" name="location" placeholder="e.g. Sichirai, Kakamega" required>
                    </div>
                    <div class="form-group">
                        <label>Monthly Rent (KSh)</label>
                        <input type="number" name="rent" placeholder="e.g. 4000" required>
                    </div>
                </div>
                <button type="submit" name="add_property_btn" class="login-btn">Submit Property</button>
            </form>
        </div>
    </div>
</body>
</html>