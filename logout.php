
<?php
// =====================================
// THE NIQUE EFFECT - USER LOGOUT
// =====================================

session_start();

// Remove all session information.
$_SESSION = [];

// Destroy the active session.
session_destroy();

// Return the user to the login page.
header("Location: login.php");
exit();
?>
