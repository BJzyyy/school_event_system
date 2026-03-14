<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

$conn = new mysqli("localhost", "root", "", "school_event_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$admin_id = $_SESSION['user_id'];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $age = !empty($_POST['age']) ? intval($_POST['age']) : 0;
    $sex = $_POST['sex'] ?? '';
    $profile_image = $_FILES['profile_image']['name'];

    // Handle image upload
    if (!empty($profile_image)) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($profile_image);
        move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file);

        // Backend logic active - ready to save age and sex
        $sql = "UPDATE users SET username=?, email=?, profile_image=?, age=?, sex=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssisi", $username, $email, $target_file, $age, $sex, $admin_id);
    } else {
        // Backend logic active - ready to save age and sex
        $sql = "UPDATE users SET username=?, email=?, age=?, sex=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssisi", $username, $email, $age, $sex, $admin_id);
    }

    if ($stmt->execute()) {
        $_SESSION['username'] = $username; // update session name
        header("Location: admin_profile.php");
        exit();
    } else {
        $error = "Failed to update profile.";
    }
}

// Fetch current profile data
$sql = "SELECT username, email, profile_image, age, sex FROM users WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile - Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding-top: 60px;
        }
        .topnav {
            position: fixed;
            top: 0;
            width: 100%;
            background-color: #2c3e50;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            z-index: 1000;
        }
        .topnav a {
            color: #ecf0f1;
            margin-right: 20px;
            text-decoration: none;
            font-weight: bold;
        }
        .topnav a:hover {
            text-decoration: underline;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2980b9;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
        }
        button {
            margin-top: 20px;
            background-color: #3498db;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
        }
        .error {
            color: red;
        }
        img {
            max-width: 100px;
            margin-top: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="topnav">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="create_event.php">Create Event</a>
    <a href="view_registrations.php">View Registrations</a>
    <a href="admin_profile.php">Profile</a>
    <a href="logout.php" style="margin-left:auto; color:#e74c3c;">Logout</a>
</div>

<div class="container">
    <h2>Edit Profile</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="post" enctype="multipart/form-data">
        <label>Username:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label>Age:</label>
        <input type="number" name="age" value="<?= htmlspecialchars($user['age'] ?? '') ?>">

        <label>Sex:</label>
        <select name="sex">
            <option value="Male" <?= ($user['sex'] ?? '') == 'Male' ? 'selected' : '' ?>>Male</option>
            <option value="Female" <?= ($user['sex'] ?? '') == 'Female' ? 'selected' : '' ?>>Female</option>
        </select>

        <label>Profile Image:</label>
        <input type="file" name="profile_image">
        <?php if (!empty($user['profile_image']) && file_exists($user['profile_image'])): ?>
            <img src="<?= $user['profile_image'] ?>" alt="Current Image">
        <?php endif; ?>

        <button type="submit">Save Changes</button>
    </form>
</div>

</body>
</html>
