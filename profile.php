<?php
session_start();
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM tbl_user WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="page-wrapper">
        <section class="form-container">
            <h2>Profile</h2>
            <?php if ($user): ?>
                <p><strong>User ID:</strong> <?= htmlspecialchars($user["id"]) ?></p>
                <p><strong>Name:</strong> <?= htmlspecialchars($user["name"]) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($user["email"]) ?></p>
                <p><strong>Joined:</strong> <?= htmlspecialchars($user["created_at"] ?? '-') ?></p>
                <div class="button-row">
                    <a class="btn btn-secondary" href="upload.php">My Gallery</a>
                </div>
            <?php else: ?>
                <p>User not found.</p>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>
