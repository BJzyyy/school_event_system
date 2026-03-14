<?php
session_start();
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once "db_connect.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: user_home.php");
    exit();
}

$event_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Fetch event details
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: user_home.php");
    exit();
}

$event = $result->fetch_assoc();

// Check if user has joined this event
$stmt_check = $conn->prepare("SELECT * FROM registrations WHERE user_id = ? AND event_id = ?");
$stmt_check->bind_param("ii", $user_id, $event_id);
$stmt_check->execute();
$is_joined = $stmt_check->get_result()->num_rows > 0;
$stmt_check->close();

// Fetch creator info
$stmt2 = $conn->prepare("SELECT username FROM users WHERE id = ?");
$stmt2->bind_param("i", $event['created_by']);
$stmt2->execute();
$creator_res = $stmt2->get_result();
$creator = $creator_res->fetch_assoc();
?>
<?php include 'includes/header.php'; ?>

<div class="container mt-4" style="max-width: 900px;">
    <div class="glass-panel" style="overflow: hidden; padding: 0;">
        
        <!-- Large Image Banner -->
        <div style="height: 350px; overflow: hidden; position: relative;">
            <?php if (!empty($event['image']) && file_exists($event['image'])): ?>
                <img src="<?= htmlspecialchars($event['image']) ?>" alt="Event Image" style="width: 100%; height: 100%; object-fit: cover;">
                <!-- Overlay gradient for text readability if title is over image, though we put title below -->
            <?php else: ?>
                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #1e293b, #0f172a); display: flex; align-items: center; justify-content: center;">
                    <span style="font-size: 5rem; opacity: 0.2;">📅</span>
                </div>
            <?php endif; ?>
        </div>

        <div style="padding: 2.5rem;">
            <div class="d-flex justify-between align-center mb-4" style="flex-wrap: wrap; gap: 1rem;">
                <h1 style="margin: 0; font-size: 2.2rem;"><?= htmlspecialchars($event['title']) ?></h1>
                
                <?php if ($is_joined): ?>
                    <span style="background: rgba(16, 185, 129, 0.2); color: #34d399; padding: 0.5rem 1rem; border-radius: 99px; font-weight: 600;">You are registered</span>
                <?php endif; ?>
            </div>

            <div class="d-flex gap-4 mb-4" style="color: var(--text-muted); font-size: 1.05rem; flex-wrap: wrap;">
                <span class="d-flex align-center"><span style="margin-right: 8px;">📅</span> <?= date('F d, Y', strtotime($event['event_date'])) ?></span>
                <span class="d-flex align-center"><span style="margin-right: 8px;">🕒</span> <?= date('g:i A', strtotime($event['event_time'])) ?></span>
                <span class="d-flex align-center"><span style="margin-right: 8px;">📍</span> <?= htmlspecialchars($event['place']) ?></span>
                <span class="d-flex align-center"><span style="margin-right: 8px;">👤</span> Created by <?= htmlspecialchars($creator['username'] ?? 'Unknown') ?></span>
            </div>
            
            <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 2rem 0;">

            <h3 style="margin-bottom: 1rem;">About Event</h3>
            <p style="color: var(--text-main); font-size: 1.1rem; line-height: 1.8; margin-bottom: 3rem;">
                <?= nl2br(htmlspecialchars($event['description'])) ?>
            </p>

            <div class="d-flex align-center" style="gap: 1rem;">
                <?php if ($is_joined): ?>
                    <form action="cancel_join.php" method="POST" onsubmit="return confirm('Are you sure you want to cancel your registration?');">
                        <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                        <button type="submit" class="btn btn-danger">Cancel Registration</button>
                    </form>
                <?php else: ?>
                    <form action="join_event.php" method="POST">
                        <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                        <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2rem; font-size: 1.1rem;">Join Event</button>
                    </form>
                <?php endif; ?>
                
                <a href="user_home.php" class="btn btn-outline">Back to Events</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
