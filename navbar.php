<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$logged_in = isset($_SESSION["user_id"]);
?>
<header class="site-header">
    <nav class="navbar">
        <a class="brand" href="index.php">MyWeb</a>
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="about.php">About</a>
            <?php if ($logged_in): ?>
                <a href="profile.php">Profile</a>
                <a href="edit_profile.php">Edit Profile</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

