<?php
session_start();
include('../config/db.php');

// Security: Only Admin can delete
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Optional: Get the image name first to delete the file from the folder too
    $get_img = mysqli_query($conn, "SELECT image FROM properties WHERE id='$id'");
    $img_data = mysqli_fetch_assoc($get_img);
    
    if ($img_data['image'] != 'default.jpg') {
        unlink("../assets/property_images/" . $img_data['image']); // Removes file from folder
    }

    $query = "DELETE FROM properties WHERE id='$id'";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = "Property deleted successfully!";
        header("Location: properties.php");
        exit();
    } else {
        header("Location: properties.php?error=failed");
    }
}
?>