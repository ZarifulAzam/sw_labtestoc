<!DOCTYPE html>
<html lang="en">
<head>
    <?php
        require('config/db.php');
    ?>
    <?php
        if(isset($_POST['registration'])) {
            $user_name = $_POST['txtname'];
            $email = $_POST['txtmail'];
            $pass = md5($_POST['txtpass']);
            $confirm_pass = md5($_POST['txtconfirm']);
            
            if($pass !== $confirm_pass) {
                echo "<script>alert('Passwords do not match')</script>";
            } else {
                // Oracle insert query with bind variables
                $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
                $stmt = oci_parse($conn, $sql);
                
                // Bind parameters
                oci_bind_by_name($stmt, ':name', $user_name);
                oci_bind_by_name($stmt, ':email', $email);
                oci_bind_by_name($stmt, ':password', $pass);
                
                // Execute query
                $result = oci_execute($stmt);
                
                if($result) {
                    // Commit the transaction
                    oci_commit($conn);
                    echo "<script>alert('Registration successful! Please login.'); window.location.href='login.php';</script>";
                    exit();
                } else {
                    $error = oci_error($stmt);
                    echo "<script>alert('Registration failed: " . $error['message'] . "')</script>";
                }
                
                // Free statement
                oci_free_statement($stmt);
            }
        }
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebApp - Register</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h2>WebApp</h2>
            </div>
            <div class="nav-menu">
                <a href="index.php" class="nav-link">Home</a>
                <a href="#about" class="nav-link">About</a>
                <a href="#contact" class="nav-link">Contact</a>
            </div>
            <div class="nav-buttons">
                <a href="login.php" class="btn btn-outline">Login</a>
                <button class="btn btn-primary active-page">Register</button>
            </div>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <div class="auth-container">
        <div class="auth-box">
            <h2>Register</h2>
            <p>Create new account</p>
            
            <form class="auth-form" method="POST" action="">
                <div class="form-group">
                    <input type="text" placeholder="Full Name" name="txtname" required>
                </div>
                <div class="form-group">
                    <input type="email" name="txtmail" placeholder="Email" required>
                </div>
                <div class="form-group password-field">
                    <input type="password" id="register-password" name="txtpass" placeholder="Password" required>
                    <span class="password-toggle" onclick="togglePassword('register-password')">👁️</span>
                </div>
                <div class="form-group password-field">
                    <input type="password" name="txtconfirm" id="register-confirm-password" placeholder="Confirm Password" required>
                    <span class="password-toggle" onclick="togglePassword('register-confirm-password')">👁️</span>
                </div>
                <button name="registration" type="submit" class="btn btn-primary btn-full">Register</button>
            </form>
            
            <div class="auth-footer">
                <p>Already have account? <a href="login.php">Login here</a></p>
            </div>
        </div>
    </div>

    <script src="assets/script.js"></script>
</body>
</html>