<?php
// Database Configuration
$host = "localhost";
$dbname = "bfarmera_bfarmers";
$username = "bfarmera_user";
$password = "EK0sy4u7Nj3*";

try {
    // DSN (Data Source Name)
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    // PDO Options for security & performance
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Exception on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch assoc arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Use native prepared statements
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"     // Full UTF-8
    ];

    // Create PDO instance
    $pdo = new PDO($dsn, $username, $password, $options);

} catch (PDOException $e) {
    // Log error for security — do NOT echo DB error to user
    error_log("DATABASE CONNECTION ERROR: " . $e->getMessage());

    // Display friendly error page
    die("<h4 style='color:#b00; text-align:center;'>⚠ Unable to connect to database. Please try again later.</h4>");
}
?>
