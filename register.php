<?php
require 'db_connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $age = !empty($_POST['age']) ? intval($_POST['age']) : 0;
    $sex = $_POST['sex'] ?? '';
    $role = $_POST['role'];

    // Basic validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            // Insert user with hashed password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Full registration with age and sex (Now Active)
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, age, sex, role) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssiss", $username, $email, $hashed_password, $age, $sex, $role);
            
            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - NwSSU School Event Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            /* Forest Green Gradient Matching Login */
            background-image: radial-gradient(at 0% 0%, hsla(110, 40%, 15%, 1) 0, transparent 50%), 
                              radial-gradient(at 50% 0%, hsla(140, 50%, 12%, 1) 0, transparent 50%), 
                              radial-gradient(at 100% 0%, hsla(160, 48%, 15%, 1) 0, transparent 50%);
            background-size: cover;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem;
        }
        .register-container {
            width: 100%;
            max-width: 500px;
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

<div class="register-container glass-panel">
    <div class="brand-logo">NwSSU EventSys</div>
    <h2 class="text-center" style="font-size: 1.5rem; margin-bottom: 0.5rem;">Create Account</h2>
    <p class="text-center mb-4" style="color: var(--text-muted);">Join the community today</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="username" class="form-control" placeholder="John Doe" required>
        </div>

        <div class="form-group">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Create a strong password" required>
            <small style="color: var(--text-muted); font-size: 0.8rem;">Must be at least 6 characters.</small>
        </div>
        <div class="form-group">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control" placeholder="18" required min="1" max="120">
        </div>

        <div class="form-group">
            <label class="form-label">Sex</label>
            <select name="sex" class="form-control" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.5rem; background: rgba(255,255,255,0.9);">
                <option value="" disabled selected>Select Sex</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>

        <!-- Hidden role selection, default to user. Or simplified UI choice if needed. -->
        <!-- Keeping the original logic's select but making it look better -->
        <div class="form-group">
            <label class="form-label">I want to be a:</label>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <label style="cursor: pointer;">
                    <input type="radio" name="role" value="user" checked style="display: none;" onchange="updateRoleUI(this)">
                    <div class="role-card selected" style="border: 1px solid var(--primary-color); background: rgba(24, 158, 46, 0.2); padding: 1rem; border-radius: var(--radius-md); text-align: center; transition: all 0.2s;">
                        <span style="font-size: 1.5rem;">👤</span><br>User
                    </div>
                </label>
                <label style="cursor: pointer;">
                    <input type="radio" name="role" value="admin" style="display: none;" onchange="updateRoleUI(this)">
                    <div class="role-card" style="border: 1px solid var(--border-color); background: rgba(0,0,0,0.2); padding: 1rem; border-radius: var(--radius-md); text-align: center; transition: all 0.2s;">
                        <span style="font-size: 1.5rem;">🛡️</span><br>Admin
                    </div>
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-full mt-2">Create Account</button>
    </form>

    <div class="mt-4 text-center">
        <p style="color: var(--text-muted); font-size: 0.95rem;">
            Already have an account? <a href="login.php">Sign in</a>
        </p>
    </div>
</div>

<script>
function updateRoleUI(radio) {
    document.querySelectorAll('.role-card').forEach(card => {
        card.style.borderColor = 'var(--border-color)';
        card.style.background = 'rgba(0,0,0,0.2)';
        card.classList.remove('selected');
    });
    
    // Select the parent div of the radio
    const card = radio.nextElementSibling;
    card.style.borderColor = 'var(--primary-color)';
    card.style.background = 'rgba(24, 158, 46, 0.2)';
    card.classList.add('selected');
}
</script>

</body>
</html>
