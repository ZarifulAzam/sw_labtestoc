<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebApp - Home</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h2>WebApp</h2>
            </div>
            <div class="nav-menu">
                <a href="#home" class="nav-link active">Home</a>
                <a href="#about" class="nav-link">About</a>
                <a href="#contact" class="nav-link">Contact</a>
            </div>
            <div class="nav-buttons">
                <a href="login.php" class="btn btn-outline">Login</a>
                <a href="register.php" class="btn btn-primary">Register</a>
            </div>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero-section">
            <div class="container">
                <h1>Simple Web Application</h1>
                <p>Easy to use web app for managing your account.</p>
                <a href="register.php" class="btn btn-large btn-primary">Sign Up Now</a>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-bottom">
            <p>2024 WebApp. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/script.js"></script>
</body>
</html>