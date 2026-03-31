<?php
session_start();

// If the user is already logged in, send them to their dashboard
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } elseif ($_SESSION['role'] == 'caretaker') {
        header("Location: caretaker/dashboard.php");
    } else {
        header("Location: tenant/index.php");
    }
    exit();
}

// If they aren't logged in, send them straight to the login page
header("Location: login.php");
exit();
?>