<?php
session_start();
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$message = "";
$user_id = $_SESSION["user_id"];
$user_name = $_SESSION["name"] ?? "User";
$user_email = $_SESSION["email"] ?? "-";

if (!is_dir("uploads")) {
    mkdir("uploads", 0755, true);
}

if (isset($_POST["upload"])) {
    $file_name = $_FILES["image"]["name"];
    $file_tmp  = $_FILES["image"]["tmp_name"];
    $file_size = $_FILES["image"]["size"];
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    $allowed = ["jpg", "jpeg", "png", "gif"];

    if (!in_array($file_ext, $allowed)) {
        $message = "Allowed file types: JPG, JPEG, PNG, GIF.";
    } elseif ($file_size > 2 * 1024 * 1024) {
        $message = "File size must be 2MB or less.";
    } else {
        $new_name = uniqid("IMG_", true) . "." . $file_ext;
        $upload_path = "uploads/" . $new_name;

        if (move_uploaded_file($file_tmp, $upload_path)) {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO tbl_upload (user_id, image_name) VALUES (?, ?)"
            );
            if (!$stmt) {
                $message = "Database error: " . mysqli_error($conn);
            } else {
                mysqli_stmt_bind_param($stmt, "is", $user_id, $new_name);
                if (mysqli_stmt_execute($stmt)) {
                    $message = "Upload successful.";
                } else {
                    $message = "Database save failed: " . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
            }
        } else {
            $message = "Upload failed.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Images</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="page-wrapper">
        <section class="form-container">
            <h2>Upload Images</h2>
            <p class="meta-text">Logged in as <strong><?= htmlspecialchars($user_name) ?></strong> | <?= htmlspecialchars($user_email) ?></p>

            <form method="post" enctype="multipart/form-data" class="upload-form">
                <label for="image" class="label">Choose image</label>
                <input type="file" id="image" name="image" required class="input-field">
                <button type="submit" name="upload" class="btn">Upload</button>
            </form>

            <?php if ($message): ?>
                <p class="info-text"><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>
        </section>

        <section class="gallery-section">
            <h2>My Images</h2>
            <div class="image-grid">
                <?php
                $stmt = mysqli_prepare(
                    $conn,
                    "SELECT * FROM tbl_upload WHERE user_id = ? ORDER BY id DESC"
                );
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "i", $user_id);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);

                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="image-card">';
                        echo '<img src="uploads/' . htmlspecialchars($row["image_name"]) . '" alt="Uploaded image">';
                        echo '<div class="image-card-footer">';
                        echo '<p class="image-name">' . htmlspecialchars($row["image_name"]) . '</p>';
                        echo '<form method="post" action="delete_file.php" class="delete-form">';
                        echo '<input type="hidden" name="image_id" value="' . (int)$row["id"] . '">';
                        echo '<button type="submit" class="btn btn-danger">Delete</button>';
                        echo '</form>';
                        echo '</div>';
                        echo '</div>';
                    }
                    mysqli_stmt_close($stmt);
                } else {
                    echo '<p class="error">Database error: ' . htmlspecialchars(mysqli_error($conn)) . '</p>';
                }
                ?>
            </div>
        </section>
    </div>
</body>
</html>
<?php
session_start();
require "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$image_id = $_POST["image_id"] ?? null;
if (!$image_id || !ctype_digit($image_id)) {
    header("Location: upload.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$stmt = mysqli_prepare($conn, "SELECT image_name FROM tbl_upload WHERE id = ? AND user_id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ii", $image_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($row) {
        $file_path = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $row['image_name'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        $delete = mysqli_prepare($conn, "DELETE FROM tbl_upload WHERE id = ? AND user_id = ?");
        if ($delete) {
            mysqli_stmt_bind_param($delete, "ii", $image_id, $user_id);
            mysqli_stmt_execute($delete);
            mysqli_stmt_close($delete);
        }
    }
}

header("Location: upload.php");
exit;
