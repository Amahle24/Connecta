<?php
session_start();
include 'db.php';

$student_id = $_SESSION['user_id'] ?? null;
$course_id = $_POST['course_id'] ?? null;
$instructor_id = $_POST['instructor_id'] ?? null;
$message = trim($_POST['message'] ?? '');

if (!$student_id || !$course_id || !$instructor_id || !$message) {
  die("Missing message data.");
}

$stmt = $conn->prepare("INSERT INTO instructor_messages (student_id, instructor_id, course_id, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiis", $student_id, $instructor_id, $course_id, $message);
$stmt->execute();

echo "<p>✅ Your message has been sent to the instructor.</p>";

?>