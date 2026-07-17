<?php
session_start();
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION["user_id"];
$message = "";
$messageType = "info-text";
$uploadDir = __DIR__ . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR . "profile";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$sql = "SELECT id, name, email, full_name, phone, address, bio, profile_image FROM tbl_user WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    header("Location: logout.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $full_name = trim($_POST["full_name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $bio = trim($_POST["bio"] ?? "");
    $profileImageName = $user["profile_image"];

    if ($name === "" || $email === "") {
        $message = "Username and email are required.";
        $messageType = "error";
    } else {
        $emailCheck = "SELECT id FROM tbl_user WHERE email = ? AND id != ?";
        $checkStmt = mysqli_prepare($conn, $emailCheck);
        mysqli_stmt_bind_param($checkStmt, "si", $email, $user_id);
        mysqli_stmt_execute($checkStmt);
        $checkResult = mysqli_stmt_get_result($checkStmt);
        $emailExists = mysqli_fetch_assoc($checkResult);
        mysqli_stmt_close($checkStmt);

        if ($emailExists) {
            $message = "That email is already in use.";
            $messageType = "error";
        } else {
            $uploadError = $_FILES["profile_image"]["error"] ?? UPLOAD_ERR_NO_FILE;
            if ($uploadError === UPLOAD_ERR_OK) {
                $fileName = $_FILES["profile_image"]["name"];
                $tmpName = $_FILES["profile_image"]["tmp_name"];
                $fileSize = (int)$_FILES["profile_image"]["size"];
                $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowedExtensions = ["jpg", "jpeg", "png", "webp"];
                $allowedMimeTypes = ["image/jpeg", "image/png", "image/webp"];

                if (!in_array($fileExt, $allowedExtensions, true)) {
                    $message = "Only JPG, JPEG, PNG, and WEBP images are allowed.";
                    $messageType = "error";
                } elseif ($fileSize > 5 * 1024 * 1024) {
                    $message = "Profile image must be 5MB or smaller.";
                    $messageType = "error";
                } else {
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mimeType = $finfo->file($tmpName);

                    if (!in_array($mimeType, $allowedMimeTypes, true) || strpos($mimeType, "image/") !== 0) {
                        $message = "Invalid image file type.";
                        $messageType = "error";
                    } elseif (str_contains($fileName, ".php") || str_contains($fileName, ".exe") || str_contains($fileName, ".phtml") || str_contains($fileName, ".phar")) {
                        $message = "Invalid file name.";
                        $messageType = "error";
                    } else {
                        $newFileName = uniqid("profile_", true) . "." . $fileExt;
                        $destination = $uploadDir . DIRECTORY_SEPARATOR . $newFileName;

                        if (move_uploaded_file($tmpName, $destination)) {
                            if (!empty($user["profile_image"])) {
                                $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $user["profile_image"];
                                if (file_exists($oldPath)) {
                                    unlink($oldPath);
                                }
                            }
                            $profileImageName = $newFileName;
                        } else {
                            $message = "Image upload failed.";
                            $messageType = "error";
                        }
                    }
                }
            } elseif ($uploadError !== UPLOAD_ERR_NO_FILE && $uploadError !== UPLOAD_ERR_OK) {
                $message = "Image upload failed.";
                $messageType = "error";
            }

            if ($message === "") {
                $updateSql = "UPDATE tbl_user SET name = ?, email = ?, full_name = ?, phone = ?, address = ?, bio = ?, profile_image = ? WHERE id = ?";
                $updateStmt = mysqli_prepare($conn, $updateSql);
                mysqli_stmt_bind_param($updateStmt, "sssssssi", $name, $email, $full_name, $phone, $address, $bio, $profileImageName, $user_id);

                if (mysqli_stmt_execute($updateStmt)) {
                    $message = "Profile updated successfully.";
                    $messageType = "info-text";
                    $_SESSION["name"] = $name;
                    $_SESSION["email"] = $email;
                    $user["name"] = $name;
                    $user["email"] = $email;
                    $user["full_name"] = $full_name;
                    $user["phone"] = $phone;
                    $user["address"] = $address;
                    $user["bio"] = $bio;
                    $user["profile_image"] = $profileImageName;
                } else {
                    $message = "Unable to update profile.";
                    $messageType = "error";
                }

                mysqli_stmt_close($updateStmt);
            }
        }
    }
}

$avatarPreview = !empty($user["profile_image"])
    ? "uploads/profile/" . $user["profile_image"]
    : "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="160" height="160"><rect width="100%" height="100%" rx="24" fill="#e5e7eb"/><circle cx="80" cy="64" r="28" fill="#9ca3af"/><path d="M32 136c8-24 28-36 48-36s40 12 48 36" fill="#9ca3af"/></svg>');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="page-wrapper">
        <section class="form-container">
            <h2>Edit Profile</h2>

            <?php if ($message): ?>
                <p class="<?= htmlspecialchars($messageType) ?>"><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="upload-form">
                <div class="profile-header">
                    <img src="<?= htmlspecialchars($avatarPreview, ENT_QUOTES, 'UTF-8') ?>" alt="Current profile" class="profile-avatar">
                    <div>
                        <label for="profile_image" class="label">Profile Image</label>
                        <input type="file" id="profile_image" name="profile_image" class="input-field">
                        <p class="meta-text">Allowed: JPG, JPEG, PNG, WEBP. Max size 5MB.</p>
                    </div>
                </div>

                <label for="name" class="label">Username</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($user["name"] ?? "") ?>" class="input-field" required>

                <label for="email" class="label">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($user["email"] ?? "") ?>" class="input-field" required>

                <label for="full_name" class="label">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($user["full_name"] ?? "") ?>" class="input-field">

                <label for="phone" class="label">Phone</label>
                <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user["phone"] ?? "") ?>" class="input-field">

                <label for="address" class="label">Address</label>
                <textarea id="address" name="address" rows="3" class="input-field"><?= htmlspecialchars($user["address"] ?? "") ?></textarea>

                <label for="bio" class="label">Bio</label>
                <textarea id="bio" name="bio" rows="4" class="input-field"><?= htmlspecialchars($user["bio"] ?? "") ?></textarea>

                <div class="button-row">
                    <button type="submit" class="btn">Save Changes</button>
                    <a href="profile.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </section>
    </div>
</body>
</html>
