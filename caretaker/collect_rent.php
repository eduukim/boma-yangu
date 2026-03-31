<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'caretaker') {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['submit_rent_btn'])) {
    $property_id = $_POST['property_id'];
    $tenant_id = $_POST['tenant_id'];
    $caretaker_id = $_SESSION['user_id'];
    $gross = $_POST['gross_amount'];
    $damages = $_POST['damage_deductions'];
    $net = $gross - $damages;

    $query = "INSERT INTO rent_collections (property_id, tenant_id, caretaker_id, gross_amount, damage_deductions, net_remittance) 
              VALUES ('$property_id', '$tenant_id', '$caretaker_id', '$gross', '$damages', '$net')";

    if (mysqli_query($conn, $query)) {
        $success = "Rent collection logged successfully!";
    }
}

// Fetch data for dropdowns
$properties = mysqli_query($conn, "SELECT * FROM properties");
$tenants = mysqli_query($conn, "SELECT * FROM users WHERE role='tenant'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Collect Rent | Caretaker</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="dashboard-body">
    <div class="main-content">
        <h1>💰 Log Rent Collection</h1>
        <div class="form-container-card">
            <?php if(isset($success)) echo "<div class='success-msg'>$success</div>"; ?>
            <form action="collect_rent.php" method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Select Property</label>
                        <select name="property_id" class="custom-select" required>
                            <?php while($p = mysqli_fetch_assoc($properties)) echo "<option value='".$p['id']."'>".$p['title']."</option>"; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Select Tenant</label>
                        <select name="tenant_id" class="custom-select" required>
                            <?php while($t = mysqli_fetch_assoc($tenants)) echo "<option value='".$t['id']."'>".$t['full_name']."</option>"; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Total Rent Collected (KSh)</label>
                        <input type="number" name="gross_amount" required>
                    </div>
                    <div class="form-group">
                        <label>Damage Deductions (If any)</label>
                        <input type="number" name="damage_deductions" value="0">
                    </div>
                </div>
                <button type="submit" name="submit_rent_btn" class="login-btn">Submit to Landlord</button>
            </form>
        </div>
    </div>
</body>
</html>