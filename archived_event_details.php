    <?php
    session_start();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: login.php");
        exit();
    }

    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        echo "Invalid event ID.";
        exit();
    }

    $event_id = (int)$_GET['id'];

    $conn = new mysqli('localhost', 'root', '', 'school_event_system');
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch event details
    $stmt = $conn->prepare("SELECT * FROM archived_events WHERE id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $event_result = $stmt->get_result();
    if ($event_result->num_rows === 0) {
        echo "Event not found.";
        exit();
    }
    $event = $event_result->fetch_assoc();

    // Fetch users who joined this event (registrations)
    $stmt2 = $conn->prepare("
        SELECT u.id, u.username, u.email 
        FROM registrations r
        JOIN users u ON r.user_id = u.id
        WHERE r.event_id = ?
    ");
    $stmt2->bind_param("i", $event_id);
    $stmt2->execute();
    $users_result = $stmt2->get_result();

    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8" />
    <title>Archived Event Details</title>
    <style>
        body {
        font-family: Arial, sans-serif;
        background: #f9f9f9;
        margin: 0;
        padding: 20px;
        color: #333;
        }
        h1, h2 {
        color: #222;
        }
        a.back-btn {
        display: inline-block;
        margin-bottom: 20px;
        padding: 8px 12px;
        background-color: #343a40;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
        transition: background 0.3s ease;
        }
        a.back-btn:hover {
        background: #0056b3;
        }
        .event-container {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        max-width: 700px;
        margin-bottom: 30px;
        }
        .event-image {
        max-width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 15px;
        }
        .event-info p {
        margin: 8px 0;
        font-size: 16px;
        }
        .users-list {
        background: white;
        padding: 15px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        max-width: 700px;
        }
        .users-list table {
        width: 100%;
        border-collapse: collapse;
        }
        .users-list th, .users-list td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
        }
        .users-list th {
        background-color: #007bff;
        color: white;
        }
        .no-users {
        font-style: italic;
        color: #666;
        padding: 10px 0;
        }
    </style>
    </head>
    <body>

    <a href="archived_events.php" class="back-btn">← Back to Archived Events</a>

    <div class="event-container">
    <?php if ($event['image'] && file_exists('uploads/' . $event['image'])): ?>
        <img src="uploads/<?php echo htmlspecialchars($event['image']); ?>" alt="Event Image" class="event-image">
    <?php else: ?>
        <div style="width:100%;height:250px;background:#eee;color:#888;display:flex;align-items:center;justify-content:center;border-radius:10px;margin-bottom:15px;font-style:italic;">No Image Available</div>
    <?php endif; ?>

    <h1><?= htmlspecialchars($event['title']) ?></h1>
    <div class="event-info">
        <p><strong>Date:</strong> <?= htmlspecialchars($event['event_date']) ?></p>
        <p><strong>Time:</strong> <?= htmlspecialchars($event['event_time']) ?></p>
        <p><strong>Place:</strong> <?= htmlspecialchars($event['place']) ?></p>
        <p><strong>Description:</strong><br><?= nl2br(htmlspecialchars($event['description'])) ?></p>
    </div>
    </div>

    <div class="users-list">
    <h2>Users Joined This Event</h2>
    <?php if ($users_result->num_rows > 0): ?>
        <table>
        <thead>
            <tr>
            <th>User ID</th>
            <th>Username</th>
            <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = $users_result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($user['id']) ?></td>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        </table>
    <?php else: ?>
        <p class="no-users">No users have joined this event yet.</p>
    <?php endif; ?>
    </div>

    </body>
    </html>

    <?php
    $stmt->close();
    $stmt2->close();
    $conn->close();
    ?>
