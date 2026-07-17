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
        profile_image VARCHAR(255) NULL,
        full_name VARCHAR(100) NULL,
        phone VARCHAR(30) NULL,
        address TEXT NULL,
        bio TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $createUploadTable = "CREATE TABLE IF NOT EXISTS tbl_upload (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NOT NULL,
        image_name VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES tbl_user(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $createLdrTable = "CREATE TABLE IF NOT EXISTS ldr_readings (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        value INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $createRelaysTable = "CREATE TABLE IF NOT EXISTS relays (
        id INT UNSIGNED PRIMARY KEY,
        state INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $createSwitchesTable = "CREATE TABLE IF NOT EXISTS switches (
        id INT UNSIGNED PRIMARY KEY,
        state INT NOT NULL DEFAULT 0,
        press_count INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $createSwitchLogsTable = "CREATE TABLE IF NOT EXISTS switch_logs (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        switch_id INT UNSIGNED NOT NULL,
        state INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (switch_id) REFERENCES switches(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    $conn->query($createUserTable);
    $conn->query($createUploadTable);
    $conn->query($createLdrTable);
    $conn->query($createRelaysTable);
    $conn->query($createSwitchesTable);
    $conn->query($createSwitchLogsTable);

    // Initialize relays and switches if empty
    $relaysCheck = $conn->query("SELECT COUNT(*) as cnt FROM relays");
    $relaysCount = $relaysCheck->fetch_assoc()['cnt'];
    if ($relaysCount == 0) {
        $conn->query("INSERT INTO relays (id, state) VALUES (1, 0), (2, 0)");
    }

    $switchesCheck = $conn->query("SELECT COUNT(*) as cnt FROM switches");
    $switchesCount = $switchesCheck->fetch_assoc()['cnt'];
    if ($switchesCount == 0) {
        $conn->query("INSERT INTO switches (id, state, press_count) VALUES (1, 0, 0), (2, 0, 0)");
    }

    $userColumns = [];
    $columnsResult = $conn->query("SHOW COLUMNS FROM tbl_user");
    if ($columnsResult) {
        while ($column = $columnsResult->fetch_assoc()) {
            $userColumns[$column['Field']] = true;
        }
    }

    $alterQueries = [];
    if (!isset($userColumns['profile_image'])) {
        $alterQueries[] = "ALTER TABLE tbl_user ADD COLUMN profile_image VARCHAR(255) NULL AFTER password";
    }
    if (!isset($userColumns['full_name'])) {
        $alterQueries[] = "ALTER TABLE tbl_user ADD COLUMN full_name VARCHAR(100) NULL AFTER profile_image";
    }
    if (!isset($userColumns['phone'])) {
        $alterQueries[] = "ALTER TABLE tbl_user ADD COLUMN phone VARCHAR(30) NULL AFTER full_name";
    }
    if (!isset($userColumns['address'])) {
        $alterQueries[] = "ALTER TABLE tbl_user ADD COLUMN address TEXT NULL AFTER phone";
    }
    if (!isset($userColumns['bio'])) {
        $alterQueries[] = "ALTER TABLE tbl_user ADD COLUMN bio TEXT NULL AFTER address";
    }
    if (!isset($userColumns['created_at'])) {
        $alterQueries[] = "ALTER TABLE tbl_user ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER bio";
    }
    if (!isset($userColumns['updated_at'])) {
        $alterQueries[] = "ALTER TABLE tbl_user ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at";
    }

    foreach ($alterQueries as $query) {
        $conn->query($query);
    }
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    echo "<h1>Database connection error</h1>";
    echo "<p>Unable to connect to the database. Please ensure MySQL/MariaDB is running in XAMPP.</p>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    exit;
}
?> 