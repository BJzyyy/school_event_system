<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'school_event_system');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle deletion if POST request received
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];
    // Prepare and execute delete query
    $stmt = $conn->prepare("DELETE FROM archived_events WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        header("Location: archived_events.php?msg=Deleted");
        exit();
    } else {
        $error = "Error deleting event.";
    }
}

$result = $conn->query("SELECT * FROM archived_events ORDER BY event_date DESC");
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-between align-center mb-4">
        <h2>Archived Events</h2>
        
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'EventArchived'): ?>
          <div class="alert alert-success py-2 px-3 mb-0">Event archived successfully.</div>
        <?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'Deleted'): ?>
          <div class="alert alert-success py-2 px-3 mb-0">Event deleted successfully.</div>
        <?php endif; ?>

        <div style="position: relative; width: 300px;">
           <input type="text" id="searchInput" class="form-control" placeholder="Search archives..." style="padding-right: 40px;">
           <span style="position: absolute; right: 12px; top: 10px; opacity: 0.5;">🔍</span>
       </div>
    </div>

    <div style="display: grid; grid-template-columns: 250px 1fr; gap: 2rem; align-items: start;">
        <!-- Sidebar Navigation -->
        <aside class="glass-panel" style="padding: 1.5rem;">
            <nav style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="admin_dashboard.php" class="btn btn-outline" style="text-align: left; border: none; color: var(--text-main);">🏠 Active Events</a>
                <a href="dashboard_overview.php" class="btn btn-outline" style="text-align: left; border: none; color: var(--text-main);">📊 Overview</a>
                <a href="create_event.php" class="btn btn-outline" style="text-align: left; border: none; color: var(--text-main);">➕ Create Event</a>
                <a href="view_registrations.php" class="btn btn-outline" style="text-align: left; border: none; color: var(--text-main);">📋 Registrations</a>
                <a href="archived_events.php" class="btn btn-primary" style="text-align: left;">🗃️ Archived</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main>
            <?php if ($result->num_rows === 0): ?>
                <div class="glass-panel" style="padding: 3rem; text-align: center;">
                    <p style="color: var(--text-muted); font-size: 1.1rem;">No archived events found.</p>
                </div>
            <?php else: ?>
                <div id="eventContainer" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <article class="glass-panel event-card" style="overflow: hidden; display: flex; flex-direction: column;">
                            <?php if (!empty($row['image']) && file_exists('uploads/' . $row['image'])): ?>
                                <div style="height: 180px; width: 100%; overflow: hidden;">
                                    <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="Event Image" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;">
                                </div>
                            <?php else: ?>
                                <div style="height: 180px; background: linear-gradient(135deg, #334155, #1e293b); display: flex; align-items: center; justify-content: center;">
                                    <span style="font-size: 3rem; opacity: 0.2;">📦</span>
                                </div>
                            <?php endif; ?>
                            
                            <div style="padding: 1.5rem; flex: 1; display: flex; flex-direction: column;">
                                <div class="d-flex justify-between align-center mb-3">
                                    <span style="background: rgba(100, 116, 139, 0.2); color: #cbd5e1; padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.75rem; font-weight: 600;">ARCHIVED</span>
                                    <small style="color: var(--text-muted);"><?= date('M d, Y', strtotime($row['event_date'])) ?></small>
                                </div>

                                <div class="event-info">
                                  <h4 style="margin-bottom: 0.5rem; font-size: 1.25rem;"><?= htmlspecialchars($row['title']) ?></h4>
                                  <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem;">
                                      📍 <?= htmlspecialchars($row['place']) ?>
                                  </p>
                                </div>
                                
                                <div class="mt-4" style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; margin-top: auto;">
                                    <!-- View Details button -->
                                    <a href="archived_event_details.php?id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-outline" style="font-size: 0.85rem;">View Details</a>

                                    <!-- Delete form button -->
                                    <form method="POST" action="archived_events.php" style="display: contents;" onsubmit="return confirm('Delete this archived event? This cannot be undone.');">
                                        <input type="hidden" name="delete_id" value="<?= htmlspecialchars($row['id']) ?>">
                                        <button type="submit" class="btn btn-danger" style="font-size: 0.85rem;">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<script>
  const searchInput = document.getElementById('searchInput');
  const container = document.getElementById('eventContainer');
  
  if (searchInput && container) {
      const cards = container.querySelectorAll('.event-card');
      searchInput.addEventListener('input', function () {
        const term = this.value.toLowerCase();
        cards.forEach(card => {
          const text = card.innerText.toLowerCase();
          card.style.display = text.includes(term) ? 'flex' : 'none';
        });
      });
  }
</script>

<?php include 'includes/footer.php'; ?>
<?php $conn->close(); ?>
