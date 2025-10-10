<?php
// Database configuration
$host = "localhost";          // Database host (usually 'localhost' for local development)
$dbname = "u743987216_nopoverty";        // Database name
$username = "u743987216_nopoverty";           // MySQL username (default for local setups)
$password = "NOpoverty123@";               // MySQL password (default is empty for local setups)

// Data Source Name (DSN) for PDO
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {
    // Create a PDO instance (connect to the database)
    $pdo = new PDO($dsn, $username, $password);

    // Set PDO attributes
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Throw exceptions on errors
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // Fetch results as associative arrays
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false); // Use real prepared statements

} catch (PDOException $e) {
    // If connection fails, display an error and stop execution
    die("Database connection failed: " . $e->getMessage());
}
?>