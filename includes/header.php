<?php
// Start the session if it has not already started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Nique Effect | Hair Studio</title>

    <!-- Connect the website stylesheet -->
    <link rel="stylesheet" href="/the-nique-effect/css/style.css?v=2">
</head>

<body>

    <!-- Main navigation bar -->
    <header class="site-header">

        <a href="index.php" class="logo">
            THE NIQUE <span>EFFECT.</span>
        </a>

        <button class="menu-toggle" id="menu-toggle"
                aria-label="Open navigation menu"
                aria-expanded="false">
            ☰
        </button>

        <nav class="navbar" id="navbar">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="gallery.php">Gallery</a>
            <a href="contact.php">Contact</a>
            <?php if (isset($_SESSION["user_id"])): ?>

    <a href="logout.php" class="login-link">Logout</a>

<?php else: ?>

    <a href="login.php" class="login-link">Login</a>

<?php endif; ?>
        </nav>

    </header>

    <main>
