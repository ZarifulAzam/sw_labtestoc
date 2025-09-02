<?php
require('config/session.php');

if(!isset($_SESSION['sessionuserid'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['sessionmail'] ?? 'user@example.com';
$user_name = explode('@', $user_email)[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebApp - Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="dashboard-sidebar">
            <div class="user-profile">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($user_name, 0, 2)); ?>
                </div>
                <div class="user-info">
                    <h3><?php echo htmlspecialchars($user_name); ?></h3>
                    <p><?php echo htmlspecialchars($user_email); ?></p>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <a href="#" class="sidebar-link active">
                    <span class="sidebar-icon">📋</span>
                    Dashboard
                </a>
                <a href="logout.php" class="sidebar-link">
                    <span class="sidebar-icon">🚪</span>
                    Logout
                </a>
            </nav>
        </div>
        
        <div class="dashboard-main">
            <div class="dashboard-content">
                <div class="dashboard-header">
                    <h1>Hello, <?php echo htmlspecialchars($user_name); ?>!</h1>
                    <p>Welcome to your dashboard</p>
                </div>
                
                <div class="content-card">
                    <h3>Your Account</h3>
                    <p>You are logged in successfully. This is your main page where you can manage your account.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/script.js"></script>
</body>
</html>