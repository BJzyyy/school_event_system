<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid event ID.");
}

$event_id = intval($_GET['id']);
$conn = new mysqli('localhost', 'root', '', 'school_event_system');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch event data to archive
$stmt_fetch = $conn->prepare("SELECT title, description, event_date, event_time, place, image, created_by FROM events WHERE id = ?");
$stmt_fetch->bind_param("i", $event_id);
$stmt_fetch->execute();
$stmt_fetch->bind_result($title, $description, $event_date, $event_time, $place, $image, $created_by);
if (!$stmt_fetch->fetch()) {
    $stmt_fetch->close();
    $conn->close();
    die("Event not found.");
}
$stmt_fetch->close();

// Insert into archived_events
$stmt_archive = $conn->prepare("INSERT INTO archived_events (title, description, event_date, event_time, place, image, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt_archive->bind_param("ssssssi", $title, $description, $event_date, $event_time, $place, $image, $created_by);
$stmt_archive->execute();
$stmt_archive->close();

// Delete image file if exists
if ($image && file_exists($image)) {
    unlink($image);
}

// Delete from events table
$stmt_delete = $conn->prepare("DELETE FROM events WHERE id = ?");
$stmt_delete->bind_param("i", $event_id);
$stmt_delete->execute();
$stmt_delete->close();

$conn->close();

// Redirect to archived events page
header("Location: archived_events.php?msg=EventArchived");
exit();
