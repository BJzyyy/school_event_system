<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['event_id'])) {
    $user_id = $_SESSION['user_id'];
    $event_id = intval($_POST['event_id']);

    // Check if user already joined
    $check_sql = "SELECT * FROM registrations WHERE user_id = ? AND event_id = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ii", $user_id, $event_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $insert_sql = "INSERT INTO registrations (user_id, event_id, registered_at) VALUES (?, ?, NOW())";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("ii", $user_id, $event_id);
        $stmt->execute();
    }
}

header("Location: user_home.php");
exit();
