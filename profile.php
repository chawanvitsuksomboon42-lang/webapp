<?php
session_start();
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION["user_id"];

$sql = "SELECT id, name, email, full_name, phone, address, bio, profile_image, created_at FROM tbl_user WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
} else {
    $fallbackSql = "SELECT id, name, email, full_name, phone, address, bio, profile_image FROM tbl_user WHERE id = ?";
    $fallbackStmt = mysqli_prepare($conn, $fallbackSql);
    if ($fallbackStmt) {
        mysqli_stmt_bind_param($fallbackStmt, "i", $user_id);
        mysqli_stmt_execute($fallbackStmt);
        $result = mysqli_stmt_get_result($fallbackStmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($fallbackStmt);
    } else {
        $user = null;
    }
}

if (!$user) {
    header("Location: logout.php");
    exit;
}

$displayName = $user["full_name"] ?: $user["name"];
$registrationDate = !empty($user["created_at"]) ? date("F j, Y", strtotime($user["created_at"])) : "N/A";
$avatarSrc = !empty($user["profile_image"])
    ? "uploads/profile/" . $user["profile_image"]
    : "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="160" height="160"><rect width="100%" height="100%" rx="24" fill="#e5e7eb"/><circle cx="80" cy="64" r="28" fill="#9ca3af"/><path d="M32 136c8-24 28-36 48-36s40 12 48 36" fill="#9ca3af"/></svg>');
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
            <div class="profile-header">
                <img src="<?= htmlspecialchars($avatarSrc, ENT_QUOTES, 'UTF-8') ?>" alt="Profile picture" class="profile-avatar">
                <div>
                    <h3><?= htmlspecialchars($displayName) ?></h3>
                    <p class="meta-text">Member since <?= htmlspecialchars($registrationDate) ?></p>
                </div>
            </div>

            <div class="profile-grid">
                <div class="info-card">
                    <p><strong>Username:</strong> <?= htmlspecialchars($user["name"] ?? '-') ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($user["email"] ?? '-') ?></p>
                    <p><strong>Full Name:</strong> <?= htmlspecialchars($user["full_name"] ?: '-') ?></p>
                </div>
                <div class="info-card">
                    <p><strong>Phone:</strong> <?= htmlspecialchars($user["phone"] ?: '-') ?></p>
                    <p><strong>Address:</strong> <?= htmlspecialchars($user["address"] ?: '-') ?></p>
                    <p><strong>Bio:</strong> <?= htmlspecialchars($user["bio"] ?: 'No bio added yet.') ?></p>
                </div>
            </div>

            <div class="button-row">
                <a class="btn" href="edit_profile.php">Edit Profile</a>
                <a class="btn btn-secondary" href="upload.php">My Gallery</a>
            </div>
        </section>
    </div>
</body>
</html>
