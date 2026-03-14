<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "school_event_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$event_id = $_GET['id'] ?? 0;
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $place = $conn->real_escape_string($_POST['place']);

    $update_image = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $img_name = basename($_FILES['image']['name']);
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . time() . "_" . $img_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $update_image = ", image='$target_file'";
        }
    }

    $sql = "UPDATE events SET 
            title='$title',
            description='$description',
            event_date='$event_date',
            event_time='$event_time',
            place='$place'
            $update_image
            WHERE id=$event_id";

    if ($conn->query($sql)) {
        $msg = "Event updated successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}

$event = $conn->query("SELECT * FROM events WHERE id=$event_id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Event</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      padding-top: 70px;
      background-color: #f8f9fa;
    }
    .navbar-dark {
      background-color: #343a40;
    }
    .form-container {
      max-width: 700px;
      margin: auto;
      padding: 30px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1);
    }
    .form-title {
      font-weight: bold;
      margin-bottom: 20px;
      text-align: center;
    }
    .form-control:focus {
      box-shadow: none;
      border-color: #343a40;
    }
    .go-back-btn {
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Admin Dashboard</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link active" href="#">Edit Event</a></li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Admin</a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="user_profile.php">View Profile</a></li>
            <li><a class="dropdown-item" href="edit_profile.php">Edit Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <div class="form-container mt-4">
    <!-- Go Back button at top -->
    <a href="admin_dashboard.php" class="btn btn-secondary go-back-btn">← Back to Admin Panel</a>

    <h4 class="form-title">Edit Event</h4>
    <?php if (!empty($msg)): ?>
      <div class="alert alert-info"><?= $msg ?></div>
    <?php endif; ?>
    <form action="edit_event.php?id=<?= $event_id ?>" method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Event Title</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($event['title']) ?>" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($event['description']) ?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Date</label>
        <input type="date" name="event_date" class="form-control" value="<?= $event['event_date'] ?>" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Time</label>
        <input type="time" name="event_time" class="form-control" value="<?= $event['event_time'] ?>" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Place</label>
        <input type="text" name="place" class="form-control" value="<?= htmlspecialchars($event['place']) ?>" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Current Image</label><br />
        <?php if ($event['image']): ?>
          <img src="<?= $event['image'] ?>" alt="Event Image" style="max-width: 100%; height: auto; border-radius: 10px;" />
        <?php else: ?>
          <p>No image uploaded.</p>
        <?php endif; ?>
      </div>
      <div class="mb-3">
        <label class="form-label">Change Image (Optional)</label>
        <input type="file" name="image" accept="image/*" class="form-control" />
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-dark px-4">Update Event</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
