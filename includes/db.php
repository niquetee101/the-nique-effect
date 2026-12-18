
<?php
// =====================================
// THE NIQUE EFFECT - DATABASE CONNECTION
// =====================================

// Read database settings from environment variables.
// Local XAMPP settings are used when no online settings exist.

$host = getenv("DB_HOST") ?: "localhost";
$port = getenv("DB_PORT") ?: "3306";
$dbname = getenv("DB_NAME") ?: "nique_effect_db";
$username = getenv("DB_USER") ?: "root";
$password = getenv("DB_PASS") ?: "";

// Default PDO settings.
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

// Enable secure TLS verification for the online database.
if ($host !== "localhost" && $host !== "127.0.0.1") {
    $caPath = getenv("DB_SSL_CA") ?: "/etc/ssl/certs/ca-certificates.crt";

    $options[PDO::MYSQL_ATTR_SSL_CA] = $caPath;
    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
}

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        $options
    );

} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Please check your database settings.");
}
?>
