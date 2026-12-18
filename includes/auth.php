
<?php
// =====================================
// THE NIQUE EFFECT - PAGE AUTHENTICATION
// =====================================

// Start the session if one has not already started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check whether the user is logged in.
if (!isset($_SESSION["user_id"])) {

    // Send visitors to the login page.
    header("Location: login.php");
    exit();
}
?>
