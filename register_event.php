<?php
session_start();
require_once 'includes/config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$event_id = intval($_GET['id'] ?? 0);
if (!$event_id) { header("Location: events.php"); exit(); }
$conn = getDbConnection();
if ($conn) {
    $uid = $_SESSION['user_id'];
    $check = $conn->prepare("SELECT id FROM event_registrations WHERE event_id=? AND user_id=?");
    $check->bind_param("ii", $event_id, $uid); $check->execute(); $check->store_result();
    if ($check->num_rows === 0) {
        $ins = $conn->prepare("INSERT INTO event_registrations (event_id, user_id) VALUES (?,?)");
        $ins->bind_param("ii", $event_id, $uid); $ins->execute(); $ins->close();
    }
    $check->close(); $conn->close();
}
header("Location: dashboard.php");
exit();
