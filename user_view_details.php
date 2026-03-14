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

// Validate event ID from GET parameter
if (!isset($_GET['event_id']) || !is_numeric($_GET['event_id'])) {
    header("Location: user_home.php");
    exit();
}

$event_id = intval($_GET['event_id']);

// Fetch event details
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // Event not found
    header("Location: user_home.php");
    exit();
}

$event = $result->fetch_assoc();

// Check if user has joined this event
$check = $conn->prepare("SELECT * FROM registrations WHERE user_id = ? AND event_id = ?");
$check->bind_param("ii", $user_id, $event_id);
$check->execute();
$has_joined = $check->get_result()->num_rows > 0;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Details - <?= htmlspecialchars($event['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f2f6;
        }
        .event-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 8px;
        }
        .container {
            max-width: 720px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<div class="container bg-white p-4 rounded shadow-sm">
    <h2><?= htmlspecialchars($event['title']) ?></h2>
    <p class="text-muted">
        <?= htmlspecialchars($event['event_date']) ?> | <?= htmlspecialchars($event['event_time']) ?><br>
        📍 <?= htmlspecialchars($event['place']) ?>
    </p>
    <?php if (!empty($event['image']) && file_exists($event['image'])): ?>
        <img src="<?= htmlspecialchars($event['image']) ?>" alt="Event Image" class="event-image mb-3">
    <?php endif; ?>
    <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>

    <?php if ($has_joined): ?>
        <a href="user_home.php?cancel_event=<?= $event['id'] ?>" class="btn btn-danger">Cancel Registration</a>
    <?php else: ?>
        <a href="user_home.php?join_event=<?= $event['id'] ?>" class="btn btn-primary">Join Event</a>
    <?php endif; ?>

    <a href="user_home.php" class="btn btn-secondary ms-2">Back to Events</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
