<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyWeb</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="page-wrapper">
        <section class="hero-card">
            <h1>Welcome to MyWeb</h1>
            <p>A simple login, register, and image upload website.</p>
            <div class="hero-actions">
                <a href="login.php" class="btn">Login</a>
                <a href="register.php" class="btn btn-secondary">Register</a>
            </div>
        </section>

        <section class="info-section">
            <div class="info-card">
                <h2>Easy to use</h2>
                <p>Create an account, log in, and upload images to your personal gallery.</p>
            </div>
            <div class="info-card">
                <h2>Simple design</h2>
                <p>A clean layout with a responsive gallery and upload form.</p>
            </div>
        </section>
    </div>
</body>
</html>