<?php
session_start(); // Start the session so we can destroy it
session_unset(); // Remove all session variables
session_destroy(); // Destroy the session completely

// Redirect back to the landing page
header("Location: index.php");
exit();
?>