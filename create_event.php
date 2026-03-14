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

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $event_date = $conn->real_escape_string($_POST['event_date']);
    $event_time = $conn->real_escape_string($_POST['event_time']);
    $place = $conn->real_escape_string($_POST['place']);

    $imagePath = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $filename = basename($_FILES['image']['name']);
        $targetFilePath = $uploadDir . time() . '_' . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
            $imagePath = $conn->real_escape_string($targetFilePath);
        } else {
            $error = "Failed to upload image.";
        }
    }

    if (!$error) {
        $created_by = $_SESSION['user_id'];
        $sql = "INSERT INTO events (title, description, event_date, event_time, place, image, created_by) 
                VALUES ('$title', '$description', '$event_date', '$event_time', '$place', '$imagePath', $created_by)";
        
        if ($conn->query($sql) === TRUE) {
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Error creating event: " . $conn->error;
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="container mt-4" style="max-width: 800px;">
    <div class="glass-panel" style="padding: 2.5rem;">
        <div class="d-flex justify-between align-center mb-4">
            <h2>Create New Event</h2>
            <a href="admin_dashboard.php" class="btn btn-outline">Back to Dashboard</a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label" for="title">Event Title</label>
                <input type="text" id="title" name="title" class="form-control" required placeholder="e.g. Annual Science Fair" autofocus />
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="5" placeholder="Detailed description of the event..."></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label class="form-label" for="event_date">Date</label>
                    <input type="date" id="event_date" name="event_date" class="form-control" required />
                </div>

                <div class="form-group">
                    <label class="form-label" for="event_time">Time</label>
                    <input type="time" id="event_time" name="event_time" class="form-control" required />
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="place">Venue / Location</label>
                <input type="text" id="place" name="place" class="form-control" required placeholder="e.g. Main Auditorium" />
            </div>

            <div class="form-group">
                <label class="form-label" for="image">Event Cover Image</label>
                <div style="border: 2px dashed var(--border-color); padding: 2rem; border-radius: var(--radius-md); text-align: center; cursor: pointer; transition: border-color 0.2s;" onclick="document.getElementById('image').click()">
                    <span style="font-size: 2rem;">📷</span>
                    <p style="margin-top: 0.5rem; color: var(--text-muted);">Click to upload image</p>
                    <input type="file" id="image" name="image" accept="image/*" style="opacity: 0; position: absolute; width: 1px; height: 1px;" onchange="this.previousElementSibling.innerText = this.files[0].name" />
                </div>
            </div>

            <div class="d-flex justify-between align-center mt-4">
                <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem;">Create Event</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
