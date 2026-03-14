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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $age = !empty($_POST['age']) ? intval($_POST['age']) : 0;
    $sex = $_POST['sex'] ?? '';

    // File upload
    if (!empty($_FILES['profile_image']['name'])) {
        $target_dir = "images/";
        $file_name = basename($_FILES["profile_image"]["name"]);
        $target_file = $target_dir . time() . "_" . $file_name;
        move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file);
    } else {
        // Keep existing image
        $get_img = $conn->prepare("SELECT profile_image FROM users WHERE id = ?");
        $get_img->bind_param("i", $user_id);
        $get_img->execute();
        $target_file = $get_img->get_result()->fetch_assoc()['profile_image'];
    }

    // Backend logic active - ready to save age and sex
    $update = $conn->prepare("UPDATE users SET username = ?, email = ?, profile_image = ?, age = ?, sex = ? WHERE id = ?");
    $update->bind_param("sssisi", $username, $email, $target_file, $age, $sex, $user_id);
    if ($update->execute()) {
        header("Location: user_profile.php");
        exit();
    } else {
        $error = "Update failed.";
    }
}

// Fetch current info
$stmt = $conn->prepare("SELECT username, email, profile_image, age, sex FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color:rgb(190, 245, 217);
            color: white;
        }
        .form-container {
            background-color: #145A32;
            border-radius: 10px;
            padding: 30px;
            color: white;
        }
        label {
            color: #ddd;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="form-container">
        <h3 class="mb-4">Edit Profile</h3>
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Age</label>
                <input type="number" name="age" class="form-control" value="<?= htmlspecialchars($user['age'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label>Sex</label>
                <select name="sex" class="form-control">
                    <option value="Male" <?= ($user['sex'] ?? '') == 'Male' ? 'selected' : '' ?>>Male</option>
                    <option value="Female" <?= ($user['sex'] ?? '') == 'Female' ? 'selected' : '' ?>>Female</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Change Profile Image</label>
                <input type="file" name="profile_image" class="form-control">
            </div>
            <button type="submit" class="btn btn-light">💾 Save Changes</button>
            <a href="user_profile.php" class="btn btn-outline-light">← Cancel</a>
        </form>
    </div>
</div>
</body>
</html>
