<?php
session_start();
include 'db.php';

$instructor_id = $_SESSION['user_id'] ?? null;
$message_id = $_POST['message_id'] ?? null;
$reply = trim($_POST['reply'] ?? '');

if (!$instructor_id || !$message_id || !$reply) {
  die("Missing reply data.");
}

$stmt = $conn->prepare("INSERT INTO instructor_replies (message_id, instructor_id, reply) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $message_id, $instructor_id, $reply);
$stmt->execute();
// Get student ID from the original message
$student_stmt = $conn->prepare("SELECT student_id FROM instructor_messages WHERE id = ?");
$student_stmt->bind_param("i", $message_id);
$student_stmt->execute();
$student_result = $student_stmt->get_result()->fetch_assoc();
$student_id = $student_result['student_id'] ?? null;

if ($student_id) {
  $notify_stmt = $conn->prepare("INSERT INTO student_notifications (student_id, message_id) VALUES (?, ?)");
  $notify_stmt->bind_param("ii", $student_id, $message_id);
  $notify_stmt->execute();
}
header("Location: instructor_messages.php");
exit;
?>

!