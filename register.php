<?php
require "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name === "" || $email === "" || $password === "") {
        $message = "Please fill in all fields.";
    } else {
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO tbl_user (name, email, password, full_name, phone, address, bio, profile_image) VALUES (?, ?, ?, ?, '', '', '', NULL)";
        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $hashPassword, $name);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Registration successful. You can now log in.";
        } else {
            $message = "This email is already registered.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="page-wrapper">
        <section class="form-container">
            <h1>Register</h1>
            <form action="register.php" method="post">
                <label for="name" class="label">Name</label>
                <input type="text" id="name" name="name" required class="input-field">

                <label for="email" class="label">Email</label>
                <input type="email" id="email" name="email" required class="input-field">

                <label for="password" class="label">Password</label>
                <input type="password" id="password" name="password" required class="input-field">

                <button type="submit" class="btn">Register</button>
            </form>

            <?php if ($message): ?>
                <p class="info-text"><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>

            <p class="small-note">Already have an account? <a href="login.php">Login</a>.</p>
        </section>
    </div>
</body>
</html>
