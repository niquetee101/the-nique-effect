<?php
// =====================================
// THE NIQUE EFFECT - PAGE AUTHENTICATION
// =====================================

// Start the session before sending any page output.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect visitors who are not logged in.
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
