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

// Get total users
$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];

// Get total events
$totalEvents = $conn->query("SELECT COUNT(*) AS total FROM events")->fetch_assoc()['total'];

// Get total registrations
$totalRegistrations = $conn->query("SELECT COUNT(*) AS total FROM registrations")->fetch_assoc()['total'];

// Get upcoming events
$nowStr = (new DateTime())->format('Y-m-d H:i:s');
$upcomingEvents = $conn->query("SELECT COUNT(*) AS total FROM events WHERE CONCAT(event_date, ' ', event_time) >= '$nowStr'")->fetch_assoc()['total'];
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-between align-center mb-4">
        <h2>Dashboard Overview</h2>
    </div>

    <div style="display: grid; grid-template-columns: 250px 1fr; gap: 2rem; align-items: start;">
        <!-- Sidebar Navigation -->
        <aside class="glass-panel" style="padding: 1.5rem;">
            <nav style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="admin_dashboard.php" class="btn btn-outline" style="text-align: left; border: none; color: var(--text-main);">🏠 Active Events</a>
                <a href="dashboard_overview.php" class="btn btn-primary" style="text-align: left;">📊 Overview</a>
                <a href="create_event.php" class="btn btn-outline" style="text-align: left; border: none; color: var(--text-main);">➕ Create Event</a>
                <a href="view_registrations.php" class="btn btn-outline" style="text-align: left; border: none; color: var(--text-main);">📋 Registrations</a>
                <a href="archived_events.php" class="btn btn-outline" style="text-align: left; border: none; color: var(--text-main);">🗃️ Archived</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem;">
                
                <!-- Total Users -->
                <div class="glass-panel p-4 hover-scale" style="padding: 2rem; text-align: center; position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -10px; right: -10px; font-size: 5rem; opacity: 0.1; color: var(--primary-color);">👥</div>
                    <h3 style="color: var(--text-muted); font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">Total Users</h3>
                    <div style="font-size: 3.5rem; font-weight: 800; color: var(--text-main); margin-top: 0.5rem;">
                        <?= $totalUsers ?>
                    </div>
                </div>

                <!-- Total Events -->
                <div class="glass-panel p-4 hover-scale" style="padding: 2rem; text-align: center; position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -10px; right: -10px; font-size: 5rem; opacity: 0.1; color: var(--warning-color);">📅</div>
                    <h3 style="color: var(--text-muted); font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">Total Events</h3>
                    <div style="font-size: 3.5rem; font-weight: 800; color: var(--text-main); margin-top: 0.5rem;">
                        <?= $totalEvents ?>
                    </div>
                </div>

                <!-- Total Registrations -->
                <div class="glass-panel p-4 hover-scale" style="padding: 2rem; text-align: center; position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -10px; right: -10px; font-size: 5rem; opacity: 0.1; color: var(--accent-color);">📝</div>
                    <h3 style="color: var(--text-muted); font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">Registrations</h3>
                    <div style="font-size: 3.5rem; font-weight: 800; color: var(--text-main); margin-top: 0.5rem;">
                        <?= $totalRegistrations ?>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="glass-panel p-4 hover-scale" style="padding: 2rem; text-align: center; position: relative; overflow: hidden;">
                     <div style="position: absolute; top: -10px; right: -10px; font-size: 5rem; opacity: 0.1; color: #60a5fa;">🚀</div>
                    <h3 style="color: var(--text-muted); font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">Upcoming</h3>
                    <div style="font-size: 3.5rem; font-weight: 800; color: var(--text-main); margin-top: 0.5rem;">
                        <?= $upcomingEvents ?>
                    </div>
                </div>

            </div>

             <div class="glass-panel mt-4" style="padding: 2rem; text-align: center;">
                 <h3 style="margin-bottom: 1rem;">Quick Actions</h3>
                 <div class="d-flex gap-4 justify-center">
                     <a href="create_event.php" class="btn btn-primary">Create New Event</a>
                     <a href="view_registrations.php" class="btn btn-outline">Manage Registrations</a>
                 </div>
             </div>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
