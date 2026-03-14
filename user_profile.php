<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

require_once "db_connect.php";
$user_id = $_SESSION['user_id'];

// Fetch user info
$stmt = $conn->prepare("SELECT username, email, profile_image, age, sex FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$profile_image = (!empty($user['profile_image']) && file_exists($user['profile_image'])) ? $user['profile_image'] : 'images/default.png';
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color:rgb(190, 245, 217);
            color: white;
        }
        .profile-card {
            background-color: #145A32;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            color: white;
        }
        .profile-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid white;
            margin-bottom: 15px;
        }
        .btn-outline-light {
            border-color: #cfcfcf;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="profile-card">
        <img src="<?= htmlspecialchars($profile_image) ?>" alt="Profile Image" class="profile-img">
        <h3><?= htmlspecialchars($user['username']) ?></h3>
        <p><?= htmlspecialchars($user['email']) ?></p>
        <p>Age: <?= htmlspecialchars($user['age'] ?? 'N/A') ?></p>
        <p>Sex: <?= htmlspecialchars($user['sex'] ?? 'N/A') ?></p>
        <a href="user_edit.php" class="btn btn-light mt-2">✏️ Edit Profile</a>
        <a href="user_home.php" class="btn btn-outline-light mt-2">🏠 Back to Home</a>
    </div>
</div>
</body>
</html>
