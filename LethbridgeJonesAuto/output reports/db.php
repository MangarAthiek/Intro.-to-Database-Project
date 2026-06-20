<?php
// db.php - Database connection for PHP 8.3 + MariaDB 11.4 on WAMP

   $host = 'localhost';
   $username = "root";
   $password = "password";
   $dbname = "lethbridge_autojones";

// Enable mysqli exceptions for easier debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $username, $password, $dbname);
    $conn->set_charset("utf8mb4"); // ensure proper UTF-8 encoding
    // Connected successfully
} catch (mysqli_sql_exception $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>