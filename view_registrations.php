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

$admin_id = $_SESSION['user_id'];

// Handle Deletion
if (isset($_GET['delete_event_id'])) {
    $delete_event_id = intval($_GET['delete_event_id']);
    // Verify ownership
    $stmt = $conn->prepare("SELECT id FROM events WHERE id = ? AND created_by = ?");
    $stmt->bind_param("ii", $delete_event_id, $admin_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        // Delete related
        $conn->query("DELETE FROM registrations WHERE event_id = $delete_event_id");
        $conn->query("DELETE FROM events WHERE id = $delete_event_id");
    }
    header("Location: view_registrations.php");
    exit();
}

$search_term = "";
$where = "WHERE created_by = $admin_id";
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_term = $conn->real_escape_string(trim($_GET['search']));
    $where .= " AND title LIKE '%$search_term%'";
}

$events = $conn->query("SELECT * FROM events $where ORDER BY event_date DESC");
?>
<?php include 'includes/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-between align-center mb-4">
        <h2>Event Registrations</h2>
        <a href="admin_dashboard.php" class="btn btn-outline">Back to Dashboard</a>
    </div>

    <form class="mb-4" method="GET" style="max-width: 500px;">
        <div style="position: relative;">
            <input type="text" name="search" class="form-control" placeholder="Search your events..." value="<?= htmlspecialchars($search_term) ?>" style="padding-right: 80px;">
            <button type="submit" class="btn btn-primary" style="position: absolute; right: 4px; top: 4px; padding: 0.4rem 1rem; font-size: 0.85rem;">Search</button>
        </div>
    </form>

    <?php if ($events->num_rows > 0): ?>
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <?php while ($event = $events->fetch_assoc()): ?>
                <div class="glass-panel" style="overflow: hidden;">
                    <div style="padding: 1.5rem; background: rgba(255, 255, 255, 0.03); border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                        <div>
                            <h3 style="margin: 0; font-size: 1.25rem;"><?= htmlspecialchars($event['title']) ?></h3>
                            <span style="color: var(--text-muted); font-size: 0.9rem;"><?= date('M d, Y', strtotime($event['event_date'])) ?></span>
                        </div>
                        <div class="d-flex gap-4">
                            <button class="btn btn-primary" onclick="toggleJoiners(<?= $event['id'] ?>)" style="padding: 0.5rem 1rem; font-size: 0.9rem;">View Attendees</button>
                            <a href="?delete_event_id=<?= $event['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete event and all registrations? This logic is irreversible.')" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Delete Event</a>
                        </div>
                    </div>

                    <div id="event-body-<?= $event['id'] ?>" style="display: none; padding: 1.5rem;">
                        <?php
                        $eid = $event['id'];
                        $users = $conn->query("SELECT u.username, u.email, u.age, u.sex, r.registered_at FROM registrations r JOIN users u ON r.user_id = u.id WHERE r.event_id = $eid ORDER BY r.registered_at DESC");
                        ?>
                        <?php if ($users->num_rows > 0): ?>
                            <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem;">
                                <thead>
                                    <tr style="text-align: left; border-bottom: 2px solid var(--border-color); color: var(--text-muted);">
                                        <th style="padding: 0.75rem;">#</th>
                                        <th style="padding: 0.75rem;">Username</th>
                                        <th style="padding: 0.75rem;">Email</th>
                                        <th style="padding: 0.75rem;">Age</th>
                                        <th style="padding: 0.75rem;">Sex</th>
                                        <th style="padding: 0.75rem;">Registered At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; while ($u = $users->fetch_assoc()): ?>
                                        <tr style="border-bottom: 1px solid var(--border-color);">
                                            <td style="padding: 0.75rem;"><?= $i++ ?></td>
                                            <td style="padding: 0.75rem; font-weight: 500;"><?= htmlspecialchars($u['username']) ?></td>
                                            <td style="padding: 0.75rem; color: var(--text-muted);"><?= htmlspecialchars($u['email']) ?></td>
                                            <td style="padding: 0.75rem; color: var(--text-muted);"><?= htmlspecialchars($u['age'] ?? 'N/A') ?></td>
                                            <td style="padding: 0.75rem; color: var(--text-muted);"><?= htmlspecialchars($u['sex'] ?? 'N/A') ?></td>
                                            <td style="padding: 0.75rem; color: var(--text-muted);"><?= $u['registered_at'] ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p style="color: var(--text-muted); font-style: italic;">No users registered yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="glass-panel" style="padding: 3rem; text-align: center;">
            <p style="color: var(--text-muted);">No created events found matching your criteria.</p>
        </div>
    <?php endif; ?>
</div>

<script>
function toggleJoiners(id) {
    const el = document.getElementById('event-body-' + id);
    if (el.style.display === 'none') {
        el.style.display = 'block';
    } else {
        el.style.display = 'none';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
