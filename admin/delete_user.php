<?php
session_start();
include('../config/db.php');

// Security: Only Admin can delete users
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Prevent Admin from deleting themselves!
    if ($id == $_SESSION['user_id']) {
        $_SESSION['error'] = "You cannot delete your own admin account!";
        header("Location: manage_users.php");
        exit();
    }

    $query = "DELETE FROM users WHERE id='$id'";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['message'] = "User removed successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete user. They might be linked to an active tenancy.";
    }
    header("Location: manage_users.php");
    exit();
}
?>