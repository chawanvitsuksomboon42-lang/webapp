<?php
// Optional: enable debug errors during development
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "myweb";

mysqli_report(MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($servername, $username, $password);
    $conn->set_charset('utf8mb4');

    if (!$conn->select_db($dbname)) {
        $conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $conn->select_db($dbname);
    }

    $createUserTable = "CREATE TABLE IF NOT EXISTS tbl_user (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $createUploadTable = "CREATE TABLE IF NOT EXISTS tbl_upload (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        image_name VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES tbl_user(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $conn->query($createUserTable);
    $conn->query($createUploadTable);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    echo "<h1>Database connection error</h1>";
    echo "<p>Unable to connect to the database. Please ensure MySQL/MariaDB is running in XAMPP.</p>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    exit;
}
?> 