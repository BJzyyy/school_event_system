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

// Fetch current user info
$stmt = $conn->prepare("SELECT username, email, profile_image FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$username = $user['username'];
$email = $user['email'];
$profile_image = (!empty($user['profile_image']) && file_exists($user['profile_image'])) ? $user['profile_image'] : 'images/default.png';

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_username = trim($_POST['username']);
    $new_email = trim($_POST['email']);

    if (empty($new_username) || empty($new_email)) {
        $error_msg = "Username and Email cannot be empty.";
    } else {
        // Handle profile image upload if file selected
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['profile_image']['tmp_name'];
            $file_name = basename($_FILES['profile_image']['name']);
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($file_ext, $allowed_exts)) {
                $new_file_name = 'uploads/profile_' . $user_id . '.' . $file_ext;
                if (move_uploaded_file($file_tmp, $new_file_name)) {
                    // Update profile image path
                    $profile_image = $new_file_name;
                } else {
                    $error_msg = "Failed to upload image.";
                }
            } else {
                $error_msg = "Invalid image file type. Allowed: jpg, jpeg, png, gif.";
            }
        }

        if (!$error_msg) {
            // Update database
            $update = $conn->prepare("UPDATE users SET username = ?, email = ?, profile_image = ? WHERE id = ?");
            $update->bind_param("sssi", $new_username, $new_email, $profile_image, $user_id);
            if ($update->execute()) {
                $success_msg = "Profile updated successfully.";
                $username = $new_username;
                $email = $new_email;
            } else {
                $error_msg = "Database update failed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f2f6;
        }
        .container {
            max-width: 600px;
            margin-top: 40px;
            background: #fff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgb(0 0 0 / 0.1);
        }
        .profile-img {
            height: 120px;
            width: 120px;
            object-fit: cover;
            border-radius: 50%;
            display: block;
            margin: 0 auto 20px auto;
        }
    </style>
</head>
<body>

<div class="container">
    <h3 class="mb-4 text-center">Edit Your Profile</h3>

    <?php if ($success_msg): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success_msg) ?></div>
    <?php endif; ?>

    <?php if ($error_msg): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_msg) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <img src="<?= htmlspecialchars($profile_image) ?>" alt="Profile Image" class="profile-img">

        <div class="mb-3">
            <label for="username" class="form-label">Username:</label>
            <input type="text" id="username" name="username" class="form-control" value="<?= htmlspecialchars($username) ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div class="mb-3">
            <label for="profile_image" class="form-label">Change Profile Image:</label>
            <input type="file" id="profile_image" name="profile_image" accept=".jpg,.jpeg,.png,.gif" class="form-control">
            <small class="text-muted">Allowed types: jpg, jpeg, png, gif.</small>
        </div>

        <button type="submit" class="btn btn-primary w-100">Update Profile</button>
        <a href="user_home.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
