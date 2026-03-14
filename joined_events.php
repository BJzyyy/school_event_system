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

$stmt = $conn->prepare("SELECT events.id, events.title, events.description, events.event_date, events.event_time, events.place, events.image 
                        FROM events 
                        JOIN registrations ON events.id = registrations.event_id 
                        WHERE registrations.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Joined Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f5f0;
            font-family: Arial, sans-serif;
        }
        .navbar-dark {
            background-color: #0B3D0B;
        }
        .event-card {
            border: 2px solid #145214;
            border-radius: 10px;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 4px 12px rgba(11, 61, 11, 0.2);
        }
        .event-card h5 {
            color: #0B3D0B;
            font-weight: bold;
        }
        .btn-danger {
            background-color: #8B0000;
            border-color: #8B0000;
        }
        .btn-danger:hover {
            background-color: #a10000;
            border-color: #a10000;
            box-shadow: 0 4px 12px rgba(139, 0, 0, 0.7);
        }
        .btn-outline-darkforest {
            color: #0B3D0B;
            border: 2px solid #0B3D0B;
        }
        .btn-outline-darkforest:hover {
            background-color: #0B3D0B;
            color: #fff;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="user_home.php">🌲 SEMS - My Events</a>
        <div class="collapse navbar-collapse justify-content-end">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="user_home.php">🏠 Home</a></li>
                <li class="nav-item"><a class="nav-link" href="user_profile.php">👤 Profile</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="logout.php">🚪 Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Event List -->
<div class="container mt-4">
    <h3 class="text-center mb-4 text-success">📋 My Joined Events</h3>
    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($event = $result->fetch_assoc()): ?>
                <div class="col-md-6 mb-4">
                    <div class="event-card">
                        <h5><?= htmlspecialchars($event['title']) ?></h5>
                        <p><?= htmlspecialchars($event['description']) ?></p>
                        <p><strong>Date:</strong> <?= htmlspecialchars($event['event_date']) ?> | 
                           <strong>Time:</strong> <?= htmlspecialchars($event['event_time']) ?></p>
                        <p><strong>Place:</strong> <?= htmlspecialchars($event['place']) ?></p>
                        <?php if (!empty($event['image']) && file_exists($event['image'])): ?>
                            <img src="<?= htmlspecialchars($event['image']) ?>" alt="Event Image" class="img-fluid rounded mb-2" style="max-height: 200px;">
                        <?php endif; ?>
                        <form action="cancel_join.php" method="POST">
                            <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                            <button type="submit" class="btn btn-danger">Cancel Registration</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted">
                <p>You haven't joined any events yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
