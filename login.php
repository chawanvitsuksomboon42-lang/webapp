<?php
session_start();
require "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $sql = "SELECT * FROM tbl_user WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["email"] = $user["email"];

        if (isset($_POST["remember"])) {
            setcookie("user_email", $email, time() + (86400 * 7), "/");
        }

        header("Location: profile.php");
        exit;
    } else {
        $message = "Invalid email or password.";
    }

    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="page-wrapper">
        <section class="form-container">
            <h2>Login</h2>

            <?php if ($message): ?>
                <p class="error"><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>

            <form method="POST">
                <label for="email" class="label">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($_COOKIE['user_email'] ?? '') ?>" class="input-field" required>

                <label for="password" class="label">Password</label>
                <input type="password" id="password" name="password" class="input-field" required>

                <label class="checkbox-label">
                    <input type="checkbox" name="remember"> Remember me
                </label>

                <button type="submit" class="btn">Login</button>
            </form>
            <p class="small-note">Don't have an account? <a href="register.php">Register here</a>.</p>
        </section>
    </div>
</body>
</html>