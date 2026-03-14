<?php
session_start();
require 'db_connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check user by email
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $username, $hashed_password, $role);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            // Password correct, create session
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            // Redirect based on role
            if ($role === 'admin') {
                header('Location: admin_dashboard.php');
                exit;
            } else {
                header('Location: user_home.php');
                exit;
            }
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No user found with that email.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NwSSU School Event Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            /* Forest Green Gradient */
            background-image: radial-gradient(at 0% 0%, hsla(110, 40%, 15%, 1) 0, transparent 50%), 
                              radial-gradient(at 50% 0%, hsla(140, 50%, 12%, 1) 0, transparent 50%), 
                              radial-gradient(at 100% 0%, hsla(160, 48%, 15%, 1) 0, transparent 50%);
            background-size: cover;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
        }
        .brand-logo {
            font-size: 2rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 2rem;
            background: linear-gradient(to right, #4ade80, #22c55e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body>

<div class="login-container glass-panel">
    <div class="brand-logo">NwSSU EventSystem</div>
    <h2 class="text-center" style="font-size: 1.5rem; margin-bottom: 0.5rem;">Welcome Back</h2>
    <p class="text-center mb-4" style="color: var(--text-muted);">Sign in to your account</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <div class="form-group d-flex justify-between align-center">
            <label class="d-flex align-center" style="gap: 0.5rem; cursor: pointer; font-size: 0.9rem; color: var(--text-muted);">
                <input type="checkbox" name="remember" style="accent-color: var(--primary-color);"> Remember me
            </label>
            <a href="#" style="font-size: 0.9rem;">Forgot password?</a>
        </div>

        <button type="submit" class="btn btn-primary w-full">Sign In</button>
    </form>

    <div class="mt-4 text-center">
        <p style="color: var(--text-muted); font-size: 0.95rem;">
            Don't have an account? <a href="register.php">Create one</a>
        </p>
    </div>
</div>

</body>
</html>
