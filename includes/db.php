
<?php
// =====================================
// THE NIQUE EFFECT - DATABASE CONNECTION
// =====================================

// Database settings are read from environment variables.
// Local XAMPP defaults are provided for development.

$host = getenv("DB_HOST") ?: "localhost";
$port = getenv("DB_PORT") ?: "3306";
$dbname = getenv("DB_NAME") ?: "nique_effect_db";
$username = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASS") ?: "";

// Connect to MySQL using PDO.
try {

    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Report database errors as exceptions.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Return database results as associative arrays.
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    // Keep database credentials and technical details private.
    error_log("Database connection failed: " . $e->getMessage());

    die("Database connection failed. Please check your database settings.");

}
?>
