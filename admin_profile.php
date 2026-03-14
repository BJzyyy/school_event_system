<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'school_event_system');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$admin_id = $_SESSION['user_id'];

$sql = "SELECT username, email, profile_image, age, sex FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding-top: 60px;
        }
        .topnav {
            position: fixed;
            top: 0;
            width: 100%;
            background-color: #2c3e50;
            display: flex;
            align-items: center;
            padding: 10px 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            z-index: 1000;
        }
        .topnav a {
            color: #ecf0f1;
            padding: 12px 18px;
            text-decoration: none;
            font-weight: bold;
            margin-right: 20px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .topnav a:hover {
            background-color: #34495e;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            background-color: #2980b9;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #3498db;
        }
    </style>
</head>
<body>

<div class="topnav">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="create_event.php">Create Event</a>
    <a href="view_registrations.php">View Registrations</a>
    <a href="admin_profile.php">Profile</a>
    <a href="logout.php" style="background-color:#e74c3c;">Logout</a>
</div>

<div class="container">
    <h2>Admin Profile</h2>
    <?php if (!empty($user['profile_image']) && file_exists($user['profile_image'])): ?>
        <img src="<?= htmlspecialchars($user['profile_image']) ?>" alt="Profile Image" class="profile-image">
    <?php else: ?>
        <img src="images/default.png" alt="Default Image" class="profile-image">
    <?php endif; ?>

    <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
    <p><strong>Age:</strong> <?= htmlspecialchars($user['age'] ?? 'N/A') ?></p>
    <p><strong>Sex:</strong> <?= htmlspecialchars($user['sex'] ?? 'N/A') ?></p>

    <a href="edit_profile.php" class="btn">Edit Profile</a>
</div>

</body>
</html>