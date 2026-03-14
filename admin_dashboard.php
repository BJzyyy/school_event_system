<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "school_event_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$search = isset($_GET['search']) ? $conn->real_escape_string(trim($_GET['search'])) : '';
$whereClause = $search ? "AND (title LIKE '%$search%' OR place LIKE '%$search%')" : '';
$nowStr = (new DateTime())->format('Y-m-d H:i:s');

$upcomingEventsSql = "SELECT events.*, users.username AS creator_name 
                      FROM events 
                      JOIN users ON events.created_by = users.id 
                      WHERE CONCAT(event_date, ' ', event_time) >= '$nowStr' $whereClause
                      ORDER BY event_date ASC, event_time ASC";

$upcomingEvents = $conn->query($upcomingEventsSql);
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-between align-center mb-4">
        <h2>Dashboard</h2>
        
        <form method="GET" class="d-flex gap-4" style="flex: 1; max-width: 400px;">
             <div style="position: relative; width: 100%;">
                <input type="text" name="search" class="form-control" placeholder="Search events..." value="<?= htmlspecialchars($search) ?>" style="padding-right: 80px;">
                <button type="submit" class="btn btn-primary" style="position: absolute; right: 4px; top: 4px; padding: 0.4rem 0.8rem; font-size: 0.85rem;">Search</button>
            </div>
        </form>
    </div>

    <div style="display: grid; grid-template-columns: 250px 1fr; gap: 2rem; align-items: start;">
        <!-- Sidebar Navigation -->
        <aside class="glass-panel" style="padding: 1.5rem;">
            <nav style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="admin_dashboard.php" class="btn btn-primary" style="text-align: left;">🏠 Active Events</a>
                <a href="dashboard_overview.php" class="btn btn-outline" style="text-align: left; border: none; color: var(--text-main);">📊 Overview</a>
                <a href="create_event.php" class="btn btn-outline" style="text-align: left; border: none; color: var(--text-main);">➕ Create Event</a>
                <a href="view_registrations.php" class="btn btn-outline" style="text-align: left; border: none; color: var(--text-main);">📋 Registrations</a>
                <a href="archived_events.php" class="btn btn-outline" style="text-align: left; border: none; color: var(--text-main);">🗃️ Archived</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main>
            <h3 class="mb-4">Upcoming Events</h3>
            
            <?php if ($upcomingEvents->num_rows === 0): ?>
                <div class="glass-panel" style="padding: 3rem; text-align: center;">
                    <p style="color: var(--text-muted); font-size: 1.1rem;">No active or upcoming events found.</p>
                    <a href="create_event.php" class="btn btn-primary mt-4">Create First Event</a>
                </div>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
                    <?php while ($row = $upcomingEvents->fetch_assoc()): ?>
                        <article class="glass-panel" style="overflow: hidden; display: flex; flex-direction: column;">
                            <?php if (!empty($row['image']) && file_exists($row['image'])): ?>
                                <div style="height: 180px; width: 100%; overflow: hidden;">
                                    <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;">
                                </div>
                            <?php else: ?>
                                <div style="height: 180px; background: linear-gradient(135deg, #1e293b, #0f172a); display: flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 3rem; opacity: 0.2;">📅</span>
                                </div>
                            <?php endif; ?>
                            
                            <div style="padding: 1.5rem; flex: 1; display: flex; flex-direction: column;">
                                <div class="d-flex justify-between align-center mb-4">
                                    <span style="background: rgba(16, 185, 129, 0.2); color: #34d399; padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.75rem; font-weight: 600;">UPCOMING</span>
                                    <small style="color: var(--text-muted);"><?= date('M d, Y', strtotime($row['event_date'])) ?></small>
                                </div>
                                
                                <h4 style="margin-bottom: 0.5rem; font-size: 1.25rem;"><?= htmlspecialchars($row['title']) ?></h4>
                                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem; flex: 1;">
                                    <?= substr(htmlspecialchars($row['description']), 0, 100) ?>...
                                </p>
                                
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; margin-top: auto;">
                                    <a href="edit_event.php?id=<?= $row['id'] ?>" class="btn btn-outline" style="font-size: 0.85rem;">Edit</a>
                                    <a href="view_registrations.php?event_id=<?= $row['id'] ?>" class="btn btn-outline" style="font-size: 0.85rem;">View</a>
                                    <a href="delete_event.php?id=<?= $row['id'] ?>" class="btn btn-danger" style="grid-column: span 2; font-size: 0.85rem;" onclick="return confirm('Delete this event? This cannot be undone.')">Delete Event</a>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
