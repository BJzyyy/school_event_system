<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] === 'admin') {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
         header("Location: admin_dashboard.php");
         exit();
    }
}

$conn = new mysqli("localhost", "root", "", "school_event_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$where = $search ? "AND (title LIKE '%$search%' OR place LIKE '%$search%')" : '';

$now = date('Y-m-d H:i:s');
$sql = "SELECT * FROM events WHERE CONCAT(event_date, ' ', event_time) >= '$now' $where ORDER BY event_date ASC, event_time ASC";
$result = $conn->query($sql);
?>
<?php include 'includes/header.php'; ?>

<!-- Dynamic Hero Section -->
<section style="text-align: center; padding: 6rem 1rem 4rem; position: relative; overflow: hidden;">
    <!-- Decorative Glow -->
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 600px; height: 600px; background: radial-gradient(circle, rgba(74, 222, 128, 0.15) 0%, transparent 70%); z-index: -1; pointer-events: none;"></div>
    
    <h1 style="font-size: 3.5rem; font-weight: 800; margin-bottom: 1.5rem; letter-spacing: -0.05em; text-shadow: 0 4px 20px rgba(0,0,0,0.5);">
        Discover <span style="background: linear-gradient(to right, #4ade80, #22c55e); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Campus Events</span>
    </h1>
    <p style="color: var(--text-muted); font-size: 1.35rem; max-width: 650px; margin: 0 auto 3rem; line-height: 1.6;">
        Join workshops, seminars, and social gatherings happening around you. Don't miss out on what's next.
    </p>
    
    <form method="GET" style="max-width: 550px; margin: 0 auto; position: relative; transition: transform 0.3s;">
        <input type="text" name="search" class="form-control" placeholder="Search for events..." value="<?= htmlspecialchars($search) ?>" style="padding: 1.2rem 1.8rem; border-radius: 99px; background: rgba(30, 41, 59, 0.6); box-shadow: 0 10px 30px -5px rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1); font-size: 1.1rem;">
        <button type="submit" class="btn btn-primary" style="position: absolute; right: 8px; top: 8px; border-radius: 99px; padding: 0.7rem 1.5rem; box-shadow: none;">Search</button>
    </form>
</section>

<div class="container mb-4">
    <?php if ($result->num_rows > 0): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 2.5rem; padding-bottom: 4rem;">
            <?php while($row = $result->fetch_assoc()): ?>
                <article class="glass-panel hover-scale" style="overflow: hidden; display: flex; flex-direction: column; height: 100%;">
                    <!-- Image -->
                    <div style="height: 220px; overflow: hidden; position: relative;">
                        <?php if (!empty($row['image']) && file_exists($row['image'])): ?>
                            <img src="<?= htmlspecialchars($row['image']) ?>" alt="Event" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s;">
                        <?php else: ?>
                             <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #1f2937, #111827); display: flex; align-items: center; justify-content: center;">
                                <span style="font-size: 3rem; opacity: 0.2; filter: grayscale(1);">📅</span>
                            </div>
                        <?php endif; ?>
                        
                        <div style="position: absolute; top: 1rem; right: 1rem; background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(8px); padding: 0.5rem 1rem; border-radius: 12px; text-align: center; color: white; border: 1px solid rgba(255,255,255,0.1);">
                             <div style="font-weight: 700; font-size: 1.2rem; line-height: 1;"><?= date('d', strtotime($row['event_date'])) ?></div>
                             <div style="font-size: 0.75rem; text-transform: uppercase; opacity: 0.9;"><?= date('M', strtotime($row['event_date'])) ?></div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div style="padding: 1.8rem; flex: 1; display: flex; flex-direction: column;">
                        <h3 style="font-size: 1.4rem; font-weight: 700; margin-bottom: 0.5rem; color: #fff;"><?= htmlspecialchars($row['title']) ?></h3>
                        
                        <div class="d-flex align-center gap-4 mb-4" style="color: var(--text-muted); font-size: 0.9rem;">
                            <span>🕒 <?= date('g:i A', strtotime($row['event_time'])) ?></span>
                            <span>📍 <?= htmlspecialchars($row['place']) ?></span>
                        </div>
                        
                        <p style="color: #9ca3af; font-size: 0.95rem; margin-bottom: 1.5rem; flex: 1; line-height: 1.6;">
                            <?= substr(htmlspecialchars($row['description']), 0, 110) ?>...
                        </p>

                        <a href="event_details.php?id=<?= $row['id'] ?>" class="btn btn-outline w-full" style="border-radius: 12px;">View Details</a>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="glass-panel" style="padding: 5rem 2rem; text-align: center; max-width: 600px; margin: 0 auto;">
            <div style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.5;">🔍</div>
            <h3 style="color: white; margin-bottom: 1rem;">No events found</h3>
            <p style="font-size: 1.1rem; color: var(--text-muted); margin-bottom: 2rem;">We couldn't find any upcoming events matching your criteria.</p>
            <a href="user_home.php" class="btn btn-primary" style="padding: 0.8rem 2rem;">Show All Events</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
