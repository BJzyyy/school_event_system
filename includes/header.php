<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$is_logged_in = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NwSSU School Event Management System</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="glass-panel" style="border-radius: 0; border-left: 0; border-right: 0; border-top: 0; position: sticky; top: 0; z-index: 100;">
        <div class="container d-flex align-center justify-between" style="height: 70px;">
            <a href="<?= $is_admin ? 'admin_dashboard.php' : 'user_home.php' ?>" style="font-size: 1.5rem; font-weight: 700; background: linear-gradient(to right, #4ade80, #22c55e); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                NwSSU EventSys
            </a>

            <div class="d-flex gap-4 align-center">
                <?php if ($is_logged_in): ?>
                    <?php if ($is_admin): ?>
                        <a href="admin_dashboard.php">Dashboard</a>
                        <a href="create_event.php">Create</a>
                    <?php else: ?>
                        <a href="user_home.php">Events</a>
                        <a href="joined_events.php">My Events</a>
                    <?php endif; ?>
                    
                    <div style="width: 1px; height: 24px; background: var(--border-color);"></div>
                    <a href="logout.php" class="btn btn-outline" style="padding: 0.4rem 1rem; font-size: 0.85rem;">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php" class="btn btn-primary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
