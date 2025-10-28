<?php
session_start();           // Start session to access current user session
session_unset();           // Unset all session variables
session_destroy();         // Destroy the session

// Redirect back to the login or home page
header("Location: login.php"); 
exit();
?>
