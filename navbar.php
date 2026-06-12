<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$logged_in = isset($_SESSION["user_id"]);
$user_name = $_SESSION["name"] ?? "Guest";
?>
<header class="site-header">
    <nav class="navbar">
        <a class="brand" href="index.php">MyWeb</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <?php if ($logged_in): ?>
                <a href="profile.php">Profile</a>
                <a href="upload.php">Gallery</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

